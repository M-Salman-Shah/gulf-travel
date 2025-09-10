<?php
declare(strict_types = 1);
namespace App\Models\Documents;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Class Document
 *
 * @property int                                                $id
 * @property string                                             $documentable_type
 * @property int                                                $documentable_id
 * @property string                                             $file_path
 * @property int|null                                           $required_document_id
 * @property \Illuminate\Support\Carbon|null                    $created_at
 * @property \Illuminate\Support\Carbon|null                    $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $documentable
 * @property-read \App\Models\Documents\RequiredDocument|null   $requiredDocument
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
class Document extends BaseModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'file_path',
        'required_document_id',
    ];

    /**
     * Get the parent documentable model (polymorphic relation).
     */
    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the required document associated with this document.
     */
    public function requiredDocument(): BelongsTo
    {
        return $this->belongsTo(RequiredDocument::class);
    }
}
