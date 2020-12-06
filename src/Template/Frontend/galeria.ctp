<section class="portada-obras">
    <div class="container">
        <h1 class="tox">Galería de Fotos</h1>
    </div>
</section>
<section class="previews gallery">
    <div class="container-fluid">
        <div class="row">
            <?php foreach ($album as $column): $child = $column?>
            <div class="col-md-4">
                <?php foreach ($child as $item):?>
                <article>
                    <a href="<?=$this->url("/img/gallery/original/{$item->filename}")?>" data-fancybox="gallery" data-caption="<?=$item->caption?>">
                    <figure class="poem">
                        <img src="<?=$this->url("/img/gallery/thumbs/{$item->filename}")?>" alt="">
                        <figcaption>
                            <div>
                                <h2><?=$item->caption?></h2>
                            </div>
                        </figcaption>
                    </figure>
                    </a>
                </article>
                <?php endforeach ?>
            </div>
            <?php endforeach ?>
        </div>
    </div>
</section>