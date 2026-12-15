<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlanLeadRequest;
use App\Services\CmsService;
use App\Services\LeadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    private CmsService $cms;
    private LeadService $leads;

    public function __construct(CmsService $cms, LeadService $leads)
    {
        $this->cms = $cms;
        $this->leads = $leads;
    }

    /**
     * Render the public Aroma Bites landing page directly from MySQL via CmsService.
     */
    public function index(): View
    {
        $data = $this->cms->getHomeData();

        return view('frontend.home.index', $data);
    }

    /**
     * Handle homepage Personal Plan Modal submission using native PRG pattern.
     */
    public function submitPlanEnquiry(StorePlanLeadRequest $request): RedirectResponse
    {
        $this->leads->createPlanLead($request->validated());

        return redirect()
            ->route('home')
            ->with('plan_success', 'Enquiry Received! Our Aroma Bites meal advisor will reach out to you shortly.')
            ->withFragment('pricing');
    }
}
