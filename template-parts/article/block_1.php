<?php
$count = $args['count'];
$item  = $args['item'] ?? [];
?>
<div id="block_<?php echo $count; ?>">
  <h2 class="h2 fz-46 fz-lg-28 mb-2 mb-lg-3">
    <?php echo $item['title']; ?>
  </h2>
  <div class="content mb-3 mb-lg-5 text--lg">
    <?php echo wpautop($item['text']); ?>
  </div>
  <?php
  if (!empty($item['image'])) {
  ?>
    <div class="content-image">
      <img src="<?php echo $item['image']; ?>" alt="image">
    </div>
  <?php
  }
  ?>
</div>