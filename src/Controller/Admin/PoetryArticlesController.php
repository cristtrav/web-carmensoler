<?php
namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Utility\Inflector;

/**
 * PoetryArticles Controller
 *
 * @property \App\Model\Table\PoetryArticlesTable $PoetryArticles
 *
 * @method \App\Model\Entity\PoetryArticle[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PoetryArticlesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $poetryArticles = $this->paginate($this->PoetryArticles);

        $this->set(compact('poetryArticles'));
    }

    /**
     * View method
     *
     * @param string|null $id Poetry Article id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $poetryArticle = $this->PoetryArticles->get($id, [
            'contain' => []
        ]);

        $this->set('poetryArticle', $poetryArticle);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $poetryArticle = $this->PoetryArticles->newEntity();
        if ($this->request->is('post')) {
            $poetryArticle = $this->PoetryArticles->patchEntity($poetryArticle, $this->request->getData());
            if ($this->PoetryArticles->save($poetryArticle)) {
                $this->Flash->success(__('The poetry article has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The poetry article could not be saved. Please, try again.'));
        }
        $this->set(compact('poetryArticle'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Poetry Article id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $poetryArticle = $this->PoetryArticles->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $poetryArticle = $this->PoetryArticles->patchEntity($poetryArticle, $this->request->getData());
            if ($this->PoetryArticles->save($poetryArticle)) {
                $this->Flash->success(__('The poetry article has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The poetry article could not be saved. Please, try again.'));
        }
        $this->set(compact('poetryArticle'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Poetry Article id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $poetryArticle = $this->PoetryArticles->get($id);
        if ($this->PoetryArticles->delete($poetryArticle)) {
            $this->Flash->success(__('The poetry article has been deleted.'));
        } else {
            $this->Flash->error(__('The poetry article could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function massiveSlug()
    {
        $articles = $this->PoetryArticles->find("all")->toArray();
        foreach ($articles as $key => $value) {
            // debug($articles[$key]);
            $articles[$key]->title = strip_tags($value->title);
            $articles[$key]->slug = Inflector::slug(mb_strtolower(strip_tags($value->title)));
            // debug($articles[$key]);
        }
        $this->PoetryArticles->saveMany($articles);
        exit;
    }
}
