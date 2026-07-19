<nav aria-label="breadcrumb" class="breadcrumb-wrapper">
  <div class="container">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item">
        <a href="<?= BASEURL; ?>">
          <i class="bi bi-house-door-fill"></i>
          Home
        </a>
      </li>

      <?php
      if (!empty($data['breadcrumb'])) :
        $last = count($data['breadcrumb']) - 1;
        foreach ($data['breadcrumb'] as $i => $item) :
      ?>
          <?php if ($i == $last) : ?>
            <li class="breadcrumb-item active" aria-current="page">
              <?= $item['title']; ?>
            </li>
          <?php else : ?>
            <li class="breadcrumb-item">
              <a href="<?= $item['url']; ?>">
                <?= $item['title']; ?>
              </a>
            </li>
          <?php endif; ?>
      <?php
        endforeach;
      endif;
      ?>
    </ol>
  </div>
</nav>