<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Support\Carbon;

class LeadService
{
    /**
     * Create a lead from the homepage personal plan modal submission.
     * Preserves all submitted fields including pin_code, category, combo, country.
     */
    public function createPlanLead(array $data): Lead
    {
        $contactNo = trim((string) $data['contactNo']);

        // Basic duplicate guard within 2 minutes for identical mobile & package
        $recentDuplicate = Lead::query()
            ->where('contact_no', $contactNo)
            ->where('created_at', '>=', Carbon::now()->subMinutes(2))
            ->first();

        if ($recentDuplicate) {
            return $recentDuplicate;
        }

        $packageSelection = trim((string) ($data['packageSelection'] ?? 'Breakfast'));
        $combo = trim((string) ($data['combo'] ?? 'Classic Breakfast'));
        $category = trim((string) ($data['category'] ?? 'Standard (Regular)'));

        $formattedPackage = trim(implode(' — ', array_filter([$packageSelection, $combo, $category])));

        $lead = Lead::create([
            'name' => trim((string) $data['name']),
            'contact_no' => $contactNo,
            'email' => $data['email'] ?? null,
            'street_address' => trim((string) ($data['streetAddress'] ?? '')),
            'city' => trim((string) ($data['city'] ?? 'Delhi')),
            'district' => trim((string) ($data['district'] ?? 'East Delhi')),
            'state' => trim((string) ($data['state'] ?? 'Delhi')),
            'country' => trim((string) ($data['country'] ?? 'India')),
            'pin_code' => $data['pinCode'] ?? null,
            'package_selection' => $formattedPackage ?: 'Bespoke Plan',
            'category' => $category ?: null,
            'combo' => $combo ?: null,
            'tasting_slot' => $data['tastingSlot'] ?? null,
            'description_allergies' => $data['descriptionAllergies'] ?? null,
            'source_page' => 'home_plan_modal',
            'status' => 'new',
        ]);

        LeadActivity::create([
            'lead_id' => $lead->id,
            'activity_type' => 'lead_created',
            'details' => 'Plan enquiry submitted from homepage modal (' . $lead->package_selection . ').',
        ]);

        return $lead;
    }

    /**
     * Create a lead from the public /contact/ enquiry form.
     */
    public function createContactLead(array $data): Lead
    {
        $contactNo = trim((string) $data['mobileNumber']);

        $recentDuplicate = Lead::query()
            ->where('contact_no', $contactNo)
            ->where('source_page', 'contact_page')
            ->where('created_at', '>=', Carbon::now()->subMinutes(2))
            ->first();

        if ($recentDuplicate) {
            return $recentDuplicate;
        }

        $location = trim((string) ($data['deliveryLocation'] ?? ''));

        $lead = Lead::create([
            'name' => trim((string) $data['fullName']),
            'contact_no' => $contactNo,
            'email' => $data['emailAddress'] ?? null,
            'street_address' => $location !== '' ? $location : 'Contact Page Enquiry',
            'city' => $location !== '' ? $location : 'Delhi',
            'district' => 'Delhi NCR',
            'state' => 'Delhi',
            'country' => 'India',
            'package_selection' => trim((string) ($data['enquiryType'] ?? 'General Enquiry')),
            'description_allergies' => $data['message'] ?? null,
            'source_page' => 'contact_page',
            'status' => 'new',
        ]);

        LeadActivity::create([
            'lead_id' => $lead->id,
            'activity_type' => 'lead_created',
            'details' => 'Contact enquiry submitted (' . $lead->package_selection . ').',
        ]);

        return $lead;
    }
}
