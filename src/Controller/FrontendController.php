<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Core\Configure;
use Cake\Event\Event;
use Cake\Network\Exception\ForbiddenException;
use Cake\Network\Exception\NotFoundException;
use Cake\View\Exception\MissingTemplateException;

/**
 * Static content controller
 *
 * This controller will render views from Template/Pages/
 *
 * @link https://book.cakephp.org/3.0/en/controllers/pages-controller.html
 */
class FrontendController extends AppController
{
    var $layout = "frontend";

    public function initialize(){
        parent::initialize();
    }

    public function beforeFilter(Event $event){
        parent::beforeFilter($event);
    }

    public function beforeRender(Event $event){
        parent::beforeRender($event);
        exec("sass css/main.scss css/main.css --style compressed");
    }

    public function index(){}
    
    public function vida(){}

    public function sobreSuObra(){}

    public function archivo($slug='')
    {
        $this->loadModel("PoetryArticles");
        if($slug){
            $article = $this->PoetryArticles->findBySlug($slug)->first();
            $related = ($this->PoetryArticles->find("all")->order("RAND()")->limit(3))->toArray();
            $this->set(compact("article","related"));
            $this->render("poema-detail");
        }else{
            $poems = $this->PoetryArticles->find("all");
            $album = $this->sortPoetry($poems);
            $poems = $poems->toArray();
            // debug(count($album)); exit;
            // debug($album); exit;
            $this->set(compact("poems","album"));
        }

    }
    public function galeria()
    {
        $this->loadModel("Gallery");
        $pics = $this->Gallery->find("all");
        $album = $this->sortGallery($pics);
        $pics = $pics->toArray();
        // debug(count($album)); exit;
        // debug($album); exit;
        $this->set(compact("pics","album"));
    }

    public function sitiosDeMemoria($page='')
    {
        if($page){
            try {
                $this->render("Sitios/{$page}");
            } catch (\Exception $e) {
                throw new NotFoundException;
            }            
        }
    }

    private function sortGallery($collection)
    {
        $itemCount = $collection->count();
        $items = $collection->toArray();
        $colCount = ceil($itemCount / 6);
        $pageCount = ceil($colCount / 3);

        $i = 0;

        $page = [
            0 => [],
            1 => [],
            2 => [],
        ];

        $index = 0;
        foreach ($items as $item){
            $page[$index][] = $item;
            $index++;

            if($index > 2) $index = 0;
        }

        $tree = $page;

        return $tree;

    }

    private function sortPoetry($collection)
    {
        $itemCount = $collection->count() - 1;
        $items = $collection->toArray();
        $colCount = ceil($itemCount / 6);
        $pageCount = ceil($colCount / 3);

        $tree = [];

        $i = 0;

        for ($x = 0; $x < $pageCount ; $x++) {
            $page = [
                0 => [],
                1 => [],
                2 => [],
            ];

            $index = 0;

            while (
                (count($page[0]) < 6) and
                (count($page[1]) < 6) and
                (count($page[2]) < 6)
            ) {
                // debug(count($page[0]).' / '.count($page[1]).' / '.count($page[2]));
                // debug($i.' / '.$itemCount);
                $page[$index][] = $items[$i];
                $i++;
                $index++;

                if($index > 2) $index = 0;
                if($i > $itemCount){
                    // debug("BREAK!");
                    break 2; // sale del while y del for
                }
            }
            // debug("BREAK! ".$x);

            $tree[$x] = $page;

        }

        return $tree;

    }
}
