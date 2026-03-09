<?php
// phpcs:ignore
namespace App\Http\Web\Repository;

use App\Base\Constant;
use App\Base\Repository;
use App\Models\Note;
use stdClass;
use Throwable;

/**
 * NoteRepository
 *
 * Handles all note data access operations.
 *
 * @category Repository
 * @package  App\Http\Web\Repository
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class NoteRepository extends Repository
{
    /**
     * Default sort field
     *
     * @var string
     */
    protected static $sortField = 'sort_order';

    /**
     * Format single item response
     *
     * @param mixed $item : Raw DB item
     *
     * @return object
     */
    protected static function format($item): object
    {
        $item = (object) $item;
        return $item;
    }

    /**
     * Get all notes ordered
     *
     * @return array
     */
    public function getAll(): array
    {
        try {
            $items = Note::orderBy('sort_order')
                ->orderBy('created_at', Constant::ORDER_BY_DESC)
                ->get()
                ->toArray();
            return self::transform($items);
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return [];
    }

    /**
     * Get distinct languages
     *
     * @return array
     */
    public function getLanguages(): array
    {
        try {
            return Note::select('language')
                ->distinct()
                ->pluck('language')
                ->toArray();
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return [];
    }

    /**
     * Get note by ID
     *
     * @param int $id : Note ID
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        try {
            $item = Note::find($id);
            return $item ? static::format($item->toArray()) : null;
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return null;
    }

    /**
     * Get previous and next notes for navigation
     *
     * @param int $id : Current note ID
     *
     * @return object {prev, next}
     */
    public function getNavigation(int $id): object
    {
        $nav = (object) ['prev' => null, 'next' => null];
        try {
            $all = Note::orderBy('sort_order')
                ->orderBy('created_at', Constant::ORDER_BY_DESC)
                ->get(['id', 'title', 'icon', 'language']);

            $ids = $all->pluck('id')->toArray();
            $pos = array_search($id, $ids);

            if ($pos !== false) {
                if ($pos > 0) {
                    $nav->prev = static::format($all[$pos - 1]->toArray());
                }
                if ($pos < count($ids) - 1) {
                    $nav->next = static::format($all[$pos + 1]->toArray());
                }
            }
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return $nav;
    }

    /**
     * Create a new note
     *
     * @param array $data : Note data
     *
     * @return object|null
     */
    public function store(array $data): ?object
    {
        try {
            $note = Note::create($data);
            return static::format($note->toArray());
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return null;
    }

    /**
     * Update a note
     *
     * @param int   $id   : Note ID
     * @param array $data : Updated data
     *
     * @return object|null
     */
    public function updateById(int $id, array $data): ?object
    {
        try {
            $note = Note::find($id);
            if ($note) {
                $note->update($data);
                return static::format($note->fresh()->toArray());
            }
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return null;
    }

    /**
     * Delete a note by ID
     *
     * @param int $id : Note ID
     *
     * @return bool
     */
    public function deleteById(int $id): bool
    {
        try {
            $note = Note::find($id);
            if ($note) {
                $note->delete();
                return true;
            }
        } catch (Throwable $e) {
            $this->handleException($e);
        }
        return false;
    }
}
