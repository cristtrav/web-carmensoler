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

    public function index(){
    }
    
    public function vida(){
    }

    public function obras($slug='')
    {
        $this->loadModel("PoetryArticles");
        if($slug){
            $article = $this->PoetryArticles->findBySlug($slug)->first();
            $related = ($this->PoetryArticles->find("all")->order("RAND()")->limit(3))->toArray();
            $this->set(compact("article","related"));
            $this->render("obras-detail");
        }else{
            $poems = ($this->PoetryArticles->find("all"))->toArray();
            $this->set(compact("poems"));
        }

    }
}
