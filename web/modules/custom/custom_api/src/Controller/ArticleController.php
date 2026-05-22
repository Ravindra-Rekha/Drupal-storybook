<?php

namespace Drupal\custom_api\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\node\Entity\Node;

class ArticleController extends ControllerBase {

  public function getArticles() {
    $query = \Drupal::entityQuery('node')
      ->condition('type', 'article')
      ->condition('status', 1)
      ->accessCheck(TRUE);

    $nids = $query->execute();

    $nodes = Node::loadMultiple($nids);

    $data = [];

    foreach ($nodes as $node) {
      $data[] = [
        'id' => $node->id(),
        'title' => $node->getTitle(),
        'body' => $node->get('body')->value ?? '',
      ];
    }

    return new JsonResponse($data);
  }

}
