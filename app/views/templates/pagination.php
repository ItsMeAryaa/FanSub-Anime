<?php if ($data['totalHalaman'] > 1) : ?>
  <nav class="mt-5">
    <ul class="pagination justify-content-center">
      <?php if ($data['page'] > 1) : ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= $data['basePaginationUrl']; ?>/<?= $data['page'] - 1; ?>">
            &laquo;
          </a>
        </li>
      <?php endif; ?>
      <?php for ($i = 1; $i <= $data['totalHalaman']; $i++) : ?>
        <li class="page-item <?= $i == $data['page'] ? 'active' : ''; ?>">
          <a class="page-link"
            href="<?= $data['basePaginationUrl']; ?>/<?= $i; ?>">
            <?= $i; ?>
          </a>
        </li>
      <?php endfor; ?>
      <?php if ($data['page'] < $data['totalHalaman']) : ?>
        <li class="page-item">
          <a class="page-link"
            href="<?= $data['basePaginationUrl']; ?>/<?= $data['page'] + 1; ?>">
            &raquo;
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
<?php endif; ?>