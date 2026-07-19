<?php

class Episode extends Controller
{
  public function detail($slug = '')
  {
    $episodeModel = $this->model('Episode_model');

    $episode = $episodeModel->getEpisodeBySlug($slug);

    if (!$episode) {
      header('Location: ' . BASEURL . '/404');
      exit;
    }

    $data['judul'] = $episode['judul'] .
      ' Episode ' .
      $episode['nomor_episode'];

    $data['episode'] = $episode;

    $data['streaming'] =
      $this->model('Streaming_model')
      ->getStreamingByEpisode($episode['id_episode']);

    $data['download'] =
      $this->model('Download_model')
      ->getDownloadByEpisode($episode['id_episode']);

    $data['episodeLain'] = $episodeModel->getEpisodeSidebar(
      $episode['id_anime'],
      $episode['nomor_episode']
    );

    $data['prevEpisode'] =
      $episodeModel->getEpisodeSebelumnya(
        $episode['id_anime'],
        $episode['nomor_episode']
      );

    $data['nextEpisode'] =
      $episodeModel->getEpisodeBerikutnya(
        $episode['id_anime'],
        $episode['nomor_episode']
      );

    $data['breadcrumb'] = [
      [
        'title' => 'Anime',
        'url' => BASEURL . '/anime'
      ],
      [
        'title' => $episode['judul'],
        'url' => BASEURL . '/anime/detail/' . $episode['anime_slug']
      ],
      [
        'title' => 'Episode ' . sprintf('%02d', $episode['nomor_episode'])
      ]
    ];

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('episode/detail', $data);
    $this->view('templates/footer');
  }
}
