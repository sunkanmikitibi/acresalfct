<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\TeamMember;

class SiteController extends Controller
{
    public function index()
    {
        $recentNews = News::published()->latest()->take(4)->get();
        $featuredNews = $recentNews->first();
        $otherNews = $recentNews->slice(1);

        return view('sitepages.index', [
            'recentNews' => $recentNews,
            'featuredNews' => $featuredNews,
            'otherNews' => $otherNews,
        ]);
    }

    public function team()
    {
        $leadership = TeamMember::where('is_leadership', true)->orderBy('order')->get();
        $members = TeamMember::where('is_leadership', false)->orderBy('order')->get();

        return view('sitepages.acresal-team', [
            'leadership' => $leadership,
            'members' => $members,
        ]);
    }

    public function teamleader(TeamMember $teamMember)
    {
        return view('sitepages.teamleader', ['teamMember' => $teamMember]);
    }

    public function location(string $location)
    {
        return view('sitepages.location', ['location' => $location]);
    }

    public function contact()
    {
        return view('sitepages.contact');
    }

    public function submitContactForm()
    {
        // Handle contact form submission logic here (e.g., validation, sending email, etc.)

        return redirect()->route('contact')->with('success', 'Your message has been sent successfully!');
    }
}
