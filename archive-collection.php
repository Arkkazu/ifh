<?php
get_header();
?>

<body id="staff" class="lower">
  <div id="wrapper">

    <?php get_template_part('inc', 'header'); ?>


    <main id="main_area">

      <div class="lower">
        <h1 class="sr-only">Collection</h1>

        <div class="main_cont fade">

          <?php get_template_part('inc', 'collection'); ?>
          <?php get_template_part('inc', 'other-collection'); ?>

        </div>

      </div>

      <?php get_template_part('inc', 'page-top'); ?>
    </main><!-- main_area -->
    <?php get_template_part('inc', 'footer'); ?>
  </div><!-- wrapper -->
  <?php get_template_part('inc', 'sp-menu'); ?>

  <!--  <script src="/wp-content/themes/ifh_theme/assets/js/swiper-bundle.min.js"></script>-->
  <script src="https://cdn.jsdelivr.net/npm/swiper@10.3.1/swiper-bundle.min.js" integrity="sha384-UpSTlZpLDzenAXs6CRRa5gU7uk1xaEJy+7uIz+c0niFDR3yuAlqzV7w0SgZhmEX3" crossorigin="anonymous"></script>
  <script src="/wp-content/themes/ifh_theme/assets/js/collection.js"></script>
  <script src="/wp-content/themes/ifh_theme/assets/js/other-collection.js"></script>


  <?php wp_footer(); ?>
</body>

</html>