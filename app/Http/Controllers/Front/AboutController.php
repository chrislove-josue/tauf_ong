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

        $volunteers = $members->where('group', 'volontaires')->values();
        $isCoordinator = fn (TeamMember $member) => str_starts_with((string) $member->role, 'Coordinateur départemental');

        return view('front.about.index', [
            'page' => Page::published()->where('slug', 'a-propos')->first(),
            'history' => Page::published()->where('slug', 'notre-histoire')->first(),
            'mission' => Page::published()->where('slug', 'mission-vision-valeurs')->first(),
            'bibliography' => Page::published()->where('slug', 'bibliographie-du-president')->first(),
            'council' => $members->where('group', 'conseil')->values(),
            'coordinators' => $volunteers->filter($isCoordinator)->values(),
            'volunteers' => $volunteers->reject($isCoordinator)->values(),
            'volunteersWithPhoto' => $volunteers->reject($isCoordinator)->filter(fn (TeamMember $member) => filled($member->photo))->values(),
            'volunteersWithoutPhoto' => $volunteers->reject($isCoordinator)->reject(fn (TeamMember $member) => filled($member->photo))->values(),
            'others' => $members->whereNotIn('group', ['conseil', 'volontaires'])->values(),
            'members' => $members->groupBy('group'),
        ]);
    }
}
