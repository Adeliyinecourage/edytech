<?php

namespace App\\Http\\Controllers\\Admin;

use App\\Http\\Controllers\\Controller;
use App\\Models\\TeamMember;
use App\\Support\\Activity;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Storage;

class TeamMemberController extends Controller
{
    public function index()
    {
        $members = TeamMember::ordered()->paginate(15);

        return view('admin.team-members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team-members.form', ['member' => new TeamMember(['is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }

        $member = TeamMember::create($data);
        Activity::log('team_member.created', $member, ['name' => $member->name]);

        return redirect()->route('admin.team-members.index')->with('status', 'Team member added.');
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team-members.form', ['member' => $teamMember]);
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')->store('team', 'public');
            if ($teamMember->photo) {
                Storage::disk('public')->delete($teamMember->photo);
            }
            $data['photo'] = $newPhoto;
        }

        $teamMember->update($data);
        Activity::log('team_member.updated', $teamMember, ['name' => $teamMember->name]);

        return redirect()->route('admin.team-members.index')->with('status', 'Team member updated.');
    }

    public function destroy(TeamMember $teamMember)
    {
        $name = $teamMember->name;
        if ($teamMember->photo) {
            Storage::disk('public')->delete($teamMember->photo);
        }
        $teamMember->delete();
        Activity::log('team_member.deleted', $teamMember, ['name' => $name]);

        return redirect()->route('admin.team-members.index')->with('status', 'Team member removed.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:120'],
            'experience' => ['nullable', 'string', 'max:120'],
            'bio' => ['required', 'string', 'max:1200'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072', 'dimensions:max_width=2400,max_height=2400'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        unset($data['photo']);
        $data['experience'] = $data['experience'] ?? null;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
