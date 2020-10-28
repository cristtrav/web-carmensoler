<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\Utility\Inflector;

/**
 * PoetryArticle Entity
 *
 * @property int $id
 * @property string $title
 * @property string $file
 * @property string $image
 * @property string $reference
 * @property string|null $publishing
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime|null $modified
 * @property \Cake\I18n\FrozenDate|null $publish_date
 * @property int $created_by
 * @property int|null $modified_by
 * @property bool $status
 */
class PoetryArticle extends Entity
{

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        'title' => true,
        'slug' => true,
        'file' => true,
        'image' => true,
        'reference' => true,
        'publishing' => true,
        'created' => true,
        'modified' => true,
        'publish_date' => true,
        'created_by' => true,
        'modified_by' => true,
        'status' => true
    ];

    public function _getTitle_clear()
    {
        return strip_tags($this->title);        
    }

    public function _getImage_url()
    {
        if($this->image){
            return strip_tags($this->title);        
        }else{
            return "placeholder.jpg";
        }
    }

    public function _getSlug()
    {
        $title = strip_tags($this->title);        
        $title = mb_strtolower($this->title);        
        return Inflector::slug($title);
    }
}
