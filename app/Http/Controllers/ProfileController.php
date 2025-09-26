<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use JeroenDesloovere\VCard\VCard;

class ProfileController extends Controller
{
    public function show($slug)
    {
        $profile = Profile::where('slug', $slug)->firstOrFail();
        return view('profile.show', compact('profile'));
    }





    public function vcard($slug)
    {
        $profile = Profile::where('slug', $slug)->firstOrFail();

        $vcard = new VCard();
        $vcard->addName($profile->last_name, $profile->first_name);
        $vcard->addCompany($profile->company);
        $vcard->addJobtitle($profile->job_title);
        $vcard->addEmail($profile->email);
        $vcard->addPhoneNumber($profile->phone, 'WORK');

        return response($vcard->getOutput(), 200, [
            'Content-Type' => 'text/vcard',
            'Content-Disposition' => 'attachment; filename="' . $profile->slug . '.vcf"',
        ]);
    }
}
