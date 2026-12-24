<?php

use PHPUnit\Framework\TestCase;
use RtfHtmlPhp\Document;
use RtfHtmlPhp\Html\HtmlFormatter;

class HexCodeTest extends TestCase
{
    /**
     * Test \'hh symbols, valid and invalid
     *
     * @dataProvider provideHexCodes
     */
    public function testHexCodes($rtf, $expected)
    {
        $formatter = new HtmlFormatter('UTF-8');
        $html = $formatter->format(new Document($rtf));

        $this->assertSame($expected, strip_tags($html));
    }

    public static function provideHexCodes()
    {
        return array(
            'valid' => array("{\\rtf1\\ansi a\\'41\\'e9b}", 'aAéb'),
            'upper case' => array("{\\rtf1\\ansi \\'E9}", 'é'),
            'no character set' => array("{\\rtf1 \\'e9}", 'é'),
            'not hex' => array("{\\rtf1\\ansi a\\'zzb}", 'azzb'),
            'half hex' => array("{\\rtf1\\ansi a\\'4zb}", 'a4zb'),
            'many' => array("{\\rtf1 " . str_repeat("\\'zz", 3) . "}", 'zzzzzz'),
            'end of group' => array("{\\rtf1\\ansi {a\\'}b}", 'ab'),
            'followed by a symbol' => array("{\\rtf1\\ansi a\\'\\'41}", 'aA'),
        );
    }
}
