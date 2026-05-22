<?php

namespace Drupal\custom_api\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;

class ExternalApiController extends ControllerBase {

  public function getEmployees() {

    $url = "https://dummy.restapiexample.com/api/v1/employees";

    // Call external API
    $response = \Drupal::httpClient()->get($url, [
      'headers' => [
        'Accept' => 'application/json',
      ],
    ]);

    // Convert JSON to PHP array
    $data = json_decode($response->getBody(), TRUE);

    // Return as JSON response
    return new JsonResponse($data);

  }

}