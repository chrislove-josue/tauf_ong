<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\TeamMember;

class AboutController extends Controller
{
    public function index()
    {
        $members = TeamMember::active()
            ->get()
            ->reject(fn (TeamMember $member) => blank($member->name) || str_contains(mb_strtolower($member->name), 'prénom nom'));

        return view('front.about.index', [
            'page' => Page::published()->where('slug', 'a-propos')->first(),
            'history' => Page::published()->where('slug', 'notre-histoire')->first(),
            'mission' => Page::published()->where('slug', 'mission-vision-valeurs')->first(),
            'bibliography' => Page::published()->where('slug', 'bibliographie-du-president')->first(),
            'council' => $members->where('group', 'conseil')->values(),
            'volunteers' => $members->where('group', 'volontaires')->values(),
            'others' => $members->whereNotIn('group', ['conseil', 'volontaires'])->values(),
            'members' => $members->groupBy('group'),
        ]);
    }

    public function history()
    {
        return redirect(route('about.index').'#histoire');
    }

    public function mission()
    {
        return redirect(route('about.index').'#mission');
    }

    public function organisation()
    {
        return redirect(route('about.index').'#organisation');
    }
}
