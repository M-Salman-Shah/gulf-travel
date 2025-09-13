<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $documentable_type
 * @property int $documentable_id
 * @property string $file_path
 * @property int|null $required_document_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static Builder|Document newModelQuery()
 * @method static Builder|Document newQuery()
 * @method static Builder|Document query()
 * @method static Builder|Document whereCreatedAt($value)
 * @method static Builder|Document whereDocumentableId($value)
 * @method static Builder|Document whereDocumentableType($value)
 * @method static Builder|Document whereFilePath($value)
 * @method static Builder|Document whereId($value)
 * @method static Builder|Document whereRequiredDocumentId($value)
 * @method static Builder|Document whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Document extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['documentable', 'tittle', 'file_path', 'traveler_id'];

}
