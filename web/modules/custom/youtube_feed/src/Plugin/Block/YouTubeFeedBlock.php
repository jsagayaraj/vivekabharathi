<?php

namespace Drupal\youtube_feed\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a YouTube Feed Block.
 *
 * @Block(
 *   id = "youtube_feed_block",
 *   admin_label = @Translation("YouTube Feed Block"),
 * )
 */
class YouTubeFeedBlock extends BlockBase {

  public function defaultConfiguration() {
    return [
      'channel_id' => '',
      'limit' => 5,
    ];
  }

  public function blockForm($form, FormStateInterface $form_state) {
    $form['channel_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('YouTube Channel ID'),
      '#default_value' => $this->configuration['channel_id'],
      '#required' => TRUE,
    ];

    $form['limit'] = [
      '#type' => 'number',
      '#title' => $this->t('Number of videos'),
      '#default_value' => $this->configuration['limit'],
      '#min' => 1,
      '#max' => 20,
    ];

    return $form;
  }

  public function blockSubmit($form, FormStateInterface $form_state) {
    $this->configuration['channel_id'] = $form_state->getValue('channel_id');
    $this->configuration['limit'] = $form_state->getValue('limit');
  }

  public function build() {
    $service = \Drupal::service('youtube_feed.service');

    $videos = $service->getLatestVideos(
      $this->configuration['channel_id'],
      $this->configuration['limit']
    );
\Drupal::logger('youtube_feed')->notice('<pre>@data</pre>', [
  '@data' => print_r($videos, TRUE),
]);
    return [
      '#theme' => 'youtube_feed',
      '#videos' => $videos,
      '#attached' => [
        'library' => ['youtube_feed/youtube_feed'],
      ],
    ];
  }
}