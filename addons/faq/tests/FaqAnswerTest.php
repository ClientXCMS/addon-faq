<?php

use App\Addons\Faq\Models\Faq;
use App\Services\Core\LocaleService;
use Tests\TestCase;

require_once __DIR__.'/Fixtures/LoadsFaq.php';

class FaqAnswerTest extends TestCase
{
    use LoadsFaq;

    private const ANSWER = "First <b onclick=\"answer()\">line</b><script>answer()</script>\n"
        .'<a href="https://example.com/help">Help</a> <a href="javascript:answer()">Other</a><img src="x" onerror="answer()">';

    public function test_the_answer_keeps_its_simple_html_and_its_line_breaks(): void
    {
        $faq = new Faq(['title' => 'Question', 'answer' => self::ANSWER]);
        $faq->id = 5001;

        $this->assertSame(
            "First <b>line</b><br />\n".'<a href="https://example.com/help">Help</a> <a>Other</a><img src="x" />',
            $faq->answerHtml()
        );
    }

    public function test_the_page_shows_the_translated_answer_the_same_way(): void
    {
        $faq = Faq::create(['title' => 'Question', 'answer' => 'Untranslated']);
        $faq->saveTranslation('answer', LocaleService::fetchCurrentLocale(), self::ANSWER);

        $this->get(route('client.faq.index'))
            ->assertOk()
            ->assertSee($faq->fresh()->answerHtml(), false)
            ->assertSee('<b>line</b><br />', false)
            ->assertDontSee('answer()', false);
    }
}
