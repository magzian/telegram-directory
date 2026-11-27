<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class LegalPolicyController extends Controller
{
    public function privacy(): Response
    {
        return $this->page('privacy');
    }

    public function terms(): Response
    {
        return $this->page('terms');
    }

    public function reporting(): Response
    {
        return $this->page('reporting');
    }

    private function page(string $policy): Response
    {
        $pages = [
            'privacy' => ['Privacy notice', 'How the directory handles limited operational data.', [
                ['What we collect', 'The public directory does not collect Telegram member identities, private messages, or channel content. We retain aggregate directory events such as join-link clicks and reports submitted through this site.'],
                ['How it is used', 'Operational data is used to maintain listings, investigate reports, and understand aggregate directory usage. Join-link clicks are not confirmed Telegram joins.'],
                ['Cookies', 'An acknowledgement cookie records that an adult-only notice was accepted. It does not identify your Telegram account.'],
            ]],
            'terms' => ['Terms of use', 'Conditions for using the Exotic Telegram Directory.', [
                ['Directory purpose', 'The directory helps visitors find reviewed Telegram communities. It does not host, reproduce, or moderate Telegram messages or private content.'],
                ['External destinations', 'Telegram links lead to third-party services. Availability, content, and participation are governed by the destination service and applicable law.'],
                ['Adult-only notice', 'This directory is intended for adults where required by applicable law. Do not continue if you are not legally permitted to access adult-oriented services in your location.'],
            ]],
            'reporting' => ['Reporting policy', 'How to report a broken, unsafe, or misleading listing.', [
                ['What to report', 'Use the report form on a channel page for broken links, scams, illegal content, or other directory concerns.'],
                ['Review process', 'Reports enter a moderator queue. A reviewer can resolve the report, dismiss it, or suspend the listing while it is investigated.'],
                ['Scope', 'A report concerns the directory listing and its destination link. Do not submit private messages, member data, or explicit content through this site.'],
            ]],
        ];

        return Inertia::render('Legal/PolicyPage', ['policy' => ['key' => $policy, 'title' => $pages[$policy][0], 'description' => $pages[$policy][1], 'sections' => $pages[$policy][2]]]);
    }
}
