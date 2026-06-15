<?php

namespace Drupal\youtube_feed\Service;

use GuzzleHttp\ClientInterface;

class YouTubeFeedService {

  protected ClientInterface $httpClient;

  public function __construct(ClientInterface $http_client) {
    $this->httpClient = $http_client;
  }

  public function getLatestVideos(string $channel_id, int $limit = 5): array {
    $url = "https://www.youtube.com/feeds/videos.xml?channel_id={$channel_id}";

    try {
      $response = $this->httpClient->get($url);
      $xml_string = $response->getBody()->getContents();
    }
    catch (\Exception $e) {
      return [];
    }

    $xml = simplexml_load_string($xml_string);
    if (!$xml || !isset($xml->entry)) {
      return [];
    }

    $videos = [];

    foreach ($xml->entry as $entry) {
      $video_id = str_replace('yt:video:', '', (string) $entry->id);

      $videos[] = [
        'title' => (string) $entry->title,
        'video_id' => $video_id,
        'published' => (string) $entry->published,
        'link' => (string) $entry->link['href'],
        'thumbnail' => "https://i.ytimg.com/vi/{$video_id}/hqdefault.jpg",
      ];

      if (count($videos) >= $limit) {
        break;
      }
    }

    return $videos;
  }
}