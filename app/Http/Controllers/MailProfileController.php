<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateProfileRequest;
use App\Services\MobileConfigGenerator;
use App\Support\MailServer;
use App\Support\MailServerRegistry;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MailProfileController extends Controller
{
    public function index(MailServerRegistry $servers): View
    {
        return view('profiles.index', ['servers' => $servers->all()]);
    }

    public function create(MailServer $server): View
    {
        return view('profiles.create', ['server' => $server]);
    }

    public function store(
        GenerateProfileRequest $request,
        MailServer $server,
        MobileConfigGenerator $generator,
    ): StreamedResponse {
        $validated = $request->validated();
        $loginLocalPart = $request->loginLocalPart();

        $profile = $generator->generate(
            $server,
            $validated['first_name'],
            $validated['last_name'],
            $loginLocalPart,
            $validated['password'],
        );

        return response()->streamDownload(
            fn () => print $profile,
            "{$loginLocalPart}-{$server->key}.mobileconfig",
            ['Content-Type' => 'application/x-apple-aspen-config'],
        );
    }
}
