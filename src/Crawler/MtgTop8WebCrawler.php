<?php

namespace App\Crawler;

use http\Client;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class MtgTop8WebCrawler
{
    public const MTGTOP8_URL = "https://www.mtgtop8.com";

    public function __construct(
        private HttpClientInterface $mtgtop8Client,
    )
    {
    }

    private function getDeckIdFromUrl(string $url): string
    {

    }

    private function parseDeck(Crawler $crawler): array
    {
        $url = $crawler->filter('div div a')->attr('href');
        preg_match("/\?e=\d+&d=(\d+)/", $url, $matches);
        $id = $matches[1];

        return [
            'id' => $id,
            'position' => $crawler->filter('div div.S14')->text(),
            'name' => $crawler->filter('div div a')->eq(1)->text(),
            'url' => $url,
            'html' => $crawler->html()
        ];
    }

    public function __invoke(string $eventId)
    {
//        $response = $this->mtgtop8Client->request("GET", "/event?e=$eventId");
//        $html = $response->getContent();
        $html = file_get_contents("data/mtgtop8/73391.html");
        $crawler = new Crawler($html);
        $title = $crawler->filter('body div div div div div div div.S14 div')->text();

        $deck = $crawler->filter('body div div div div div div div.chosen_tr');
        $deckNodes = $deck->ancestors()->first();
        $decks = $deckNodes->children(':not(.S14)')->each($this->parseDeck(...));
        dump($decks);
    }
}
