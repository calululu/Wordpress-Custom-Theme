<?php

namespace palazzina_creativa_theme;
// pct\link_button("hi");


function link_button($text,  int $btnType = 1, $link = "#")
{ ?>
  <a href='<?= $link ?>' class="pct_btn <?= match ($btnType) {
                                          2 => "pct_btn--2",
                                          default => "pct_btn--1",
                                        }; ?>">
    <?= $text ?>
  </a>
<?php
} ?>