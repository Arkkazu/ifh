<?php
$nail_salons = [
  ['url' => '/ang_n_honten/', 'image' => 'shop-angh.webp', 'name' => 'Angelique Nail honten', 'address' => '群馬県高崎市棟高町1802-306', 'tel' => '027-381-5133'],
  ['url' => '/ang_n_iizuka/', 'image' => 'shop-angI.webp', 'name' => 'Angelique Nail iizuka', 'address' => '群馬県高崎市飯塚町222-3', 'tel' => '027-388-9675'],
  ['url' => '/ang_n_maebashi/', 'image' => 'shop-angB.webp', 'name' => 'Angelique Nail maebashi', 'address' => '群馬県前橋市元総社町1983', 'tel' => '027-289-9332'],
  ['url' => '/ang_n_isesaki/', 'image' => 'shop-angB_i.webp', 'name' => 'Angelique Nail isesaki', 'address' => '群馬県伊勢崎市安堀町207-1', 'tel' => '0270-27-4572'],
];
?>
<div class="flex justify-center">
  <h2 class="c-section-title">Nail salon list</h2>
</div>

<ul class="mt-40 md:mt-80 flex flex-wrap gap-40 pc:gap-80">
  <?php foreach ($nail_salons as $salon) : ?>
    <li class="w-full sp:w-[calc((100%-40rem)/2)] md:w-[calc((100%-80rem)/3)] pc:w-[calc((100%-160rem)/3)]">
      <a href="<?php echo esc_url($salon['url']); ?>" class="block">
        <div class="aspect-[680/300]">
          <img class="w-full h-full object-cover" src="<?php echo esc_url('/wp-content/themes/ifh_theme/assets/media/images/lower/' . $salon['image']); ?>" alt="" width="680" height="300" loading="lazy">
        </div>
        <p class="mt-5 font-josefin text-14 md:text-16 font-normal"><?php echo esc_html($salon['name']); ?></p>
        <p class="text-12 md:text-14 leading-[1.6]"><?php echo esc_html($salon['address']); ?></p>
        <p class="text-12 md:text-14 leading-[1.6]"><?php echo esc_html($salon['tel']); ?></p>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
