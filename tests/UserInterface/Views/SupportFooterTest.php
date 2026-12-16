<?php

declare(strict_types=1);

it('should render the support email', function (): void {
    $this
        ->blade('<x-ark-support-footer email="support@example.com" />')
        ->assertSee('support@example.com')
        ->assertSeeHtml('href="mailto:support@example.com"')
        ->assertSeeHtml('class="button-primary w-full text-center"')
        ->assertSee(trans('ui::pages.support-footer.help_title'))
        ->assertSee(trans('ui::pages.support-footer.support_title'));
});

it('should hide the documentation button and bottom section without them', function (): void {
    $this
        ->blade('<x-ark-support-footer email="support@example.com" />')
        ->assertDontSee(trans('ui::pages.support-footer.documentation'))
        ->assertDontSeeHtml('border-dashed');
});

it('should render the documentation button', function (): void {
    $this
        ->blade('<x-ark-support-footer email="support@example.com" documentation-url="https://docs.example.com" />')
        ->assertSee(trans('ui::pages.support-footer.documentation'))
        ->assertSeeHtml('href="https://docs.example.com"');
});

it('should render the default slot in the help card', function (): void {
    $this
        ->blade('<x-ark-support-footer email="support@example.com"><a href="/careers">Careers</a></x-ark-support-footer>')
        ->assertSeeHtml('<a href="/careers">Careers</a>');
});

it('should render the bottom slot with its attributes', function (): void {
    $this
        ->blade('<x-ark-support-footer email="support@example.com"><x-slot:bottom class="unicorn-bottom"><span>Partners</span></x-slot:bottom></x-ark-support-footer>')
        ->assertSeeHtml('<span>Partners</span>')
        ->assertSeeHtml('class="sm:border-t border-theme-secondary-800 unicorn-bottom"')
        ->assertSeeHtml('border-dashed');
});

it('should allow overriding texts and colors', function (): void {
    $view = $this
        ->blade('<x-ark-support-footer
            email="support@example.com"
            help-title="Custom Help"
            help-description="Custom help description"
            background-color="bg-unicorn"
            border-color="border-unicorn"
            send-email-class="button-unicorn"
            documentation-url="https://docs.example.com"
            outline-button-class="border-unicorn-outline"
        />')
        ->assertSee('Custom Help')
        ->assertSee('Custom help description')
        ->assertSeeHtml('bg-unicorn')
        ->assertSeeHtml('border-unicorn')
        ->assertSeeHtml('class="button-unicorn w-full text-center"')
        ->assertDontSeeHtml('border-theme-turquoise-700');

    expect(substr_count((string) $view, 'border-unicorn-outline'))->toBe(2);
});
