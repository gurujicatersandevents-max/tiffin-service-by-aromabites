<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactLeadRequest;
use App\Services\CmsService;
use App\Services\LeadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    private CmsService $cms;
    private LeadService $leads;

    public function __construct(CmsService $cms, LeadService $leads)
    {
        $this->cms = $cms;
        $this->leads = $leads;
    }

    public function contact(): View
    {
        return view('frontend.pages.contact', [
            'company' => $this->cms->getCompanyProfile(),
            'seo' => $this->cms->getSeo('contact', [
                'meta_title' => 'Contact Us | Aroma Bites Pure Veg Tiffin Service Delhi',
                'meta_description' => 'Reach out to Aroma Bites in Dilshad Garden, Delhi for breakfast, lunch, and dinner tiffin subscriptions, trials, and corporate orders.',
            ]),
        ]);
    }

    public function submitContact(StoreContactLeadRequest $request): RedirectResponse
    {
        $this->leads->createContactLead($request->validated());

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Enquiry Sent Successfully! Thank you for contacting Aroma Bites. Our team will review your request and connect with you shortly.')
            ->withFragment('enquiry-form');
    }

    public function privacyPolicy(): View
    {
        return view('frontend.pages.privacy-policy', [
            'company' => $this->cms->getCompanyProfile(),
            'seo' => $this->cms->getSeo('privacy-policy', [
                'meta_title' => 'Privacy Policy | Aroma Bites',
                'meta_description' => 'Read the Privacy Policy of Aroma Bites regarding customer information, meal delivery data, and privacy protection.',
            ]),
        ]);
    }

    public function refundAndCancellation(): View
    {
        return view('frontend.pages.refund-and-cancellation', [
            'company' => $this->cms->getCompanyProfile(),
            'seo' => $this->cms->getSeo('refund-and-cancellation', [
                'meta_title' => 'Refund and Cancellation Policy | Aroma Bites',
                'meta_description' => 'Understand subscription pauses, cancellations, meal credits, and refund rules at Aroma Bites.',
            ]),
        ]);
    }

    public function termsOfService(): View
    {
        return view('frontend.pages.terms-of-service', [
            'company' => $this->cms->getCompanyProfile(),
            'seo' => $this->cms->getSeo('terms-of-service', [
                'meta_title' => 'Terms of Service | Aroma Bites',
                'meta_description' => 'Terms and conditions governing Aroma Bites daily tiffin subscriptions, delivery guidelines, and customer conduct.',
            ]),
        ]);
    }
}
