<?php

namespace Tests\Feature\Mail;

use App\Mail\GenericMailable;
use Tests\TestCase;

class ApplicantMessageTemplateTest extends TestCase
{
    public function test_renders_applicant_message_with_body_opening_and_store(): void
    {
        $html = (new GenericMailable('applicant_message', 'Interview invite', [
            'subject' => 'Interview invite',
            'body_html' => '<p>Hi <strong>Sam</strong></p>',
            'store' => '03795-00001',
            'opening' => 'Crew Member',
        ]))->render();

        $this->assertStringContainsString('<strong>Sam</strong>', $html);
        $this->assertStringContainsString('Crew Member', $html);
        $this->assertStringContainsString('Store 03795-00001', $html);
        $this->assertStringContainsString('You are receiving this because you applied for a job with us.', $html);
    }

    public function test_renders_without_store_or_opening(): void
    {
        $html = (new GenericMailable('applicant_message', 'Interview invite', [
            'subject' => 'Interview invite',
            'body_html' => '<p>Hi <strong>Sam</strong></p>',
        ]))->render();

        $this->assertStringContainsString('<strong>Sam</strong>', $html);
        $this->assertStringContainsString('You are receiving this because you applied for a job with us.', $html);
        $this->assertStringNotContainsString('Store ', $html);
    }
}
