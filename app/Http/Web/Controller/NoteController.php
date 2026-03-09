<?php
// phpcs:ignore
namespace App\Http\Web\Controller;

use App\Http\Web\Repository\NoteRepository;
use Illuminate\Http\Request;

/**
 * NoteController
 *
 * Handles all note CRUD operations and HTML import.
 *
 * @category Controller
 * @package  App\Http\Web\Controller
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class NoteController extends BaseController
{
    /**
     * Controller construct
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        self::$cls = NoteRepository::getInstance();
    }

    /**
     * Display a listing of notes
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $data['notes'] = self::$cls->getAll();
        $data['languages'] = self::$cls->getLanguages();
        return view(self::$ns . 'note.index', $data);
    }

    /**
     * Show the form for creating a new note
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view(self::$ns . 'note.create');
    }

    /**
     * Store a newly created note
     *
     * @param Request $request : HTTP request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'language'   => 'required|string|max:50',
            'content'    => 'required|string',
            'icon'       => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['icon'] = $validated['icon'] ?: '📝';
        $validated['sort_order'] = $validated['sort_order'] ?: 0;

        self::$cls->store($validated);

        return redirect()->route('note.index')
            ->with('success', 'Đã tạo ghi chú thành công!');
    }

    /**
     * Display the specified note
     *
     * @param int $id : Note ID
     *
     * @return \Illuminate\View\View
     */
    public function show(int $id)
    {
        $data['note'] = self::$cls->getById($id);
        if (empty($data['note'])) {
            abort(404);
        }
        $data['nav'] = self::$cls->getNavigation($id);
        return view(self::$ns . 'note.detail', $data);
    }

    /**
     * Return raw HTML content of a note
     *
     * @param int $id : Note ID
     *
     * @return \Illuminate\Http\Response
     */
    public function raw(int $id)
    {
        $note = self::$cls->getById($id);
        if (empty($note)) {
            abort(404);
        }
        return response($note->content)
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    /**
     * Show the form for editing the specified note
     *
     * @param int $id : Note ID
     *
     * @return \Illuminate\View\View
     */
    public function edit(int $id)
    {
        $data['note'] = self::$cls->getById($id);
        if (empty($data['note'])) {
            abort(404);
        }
        return view(self::$ns . 'note.edit', $data);
    }

    /**
     * Update the specified note
     *
     * @param Request $request : HTTP request
     * @param int     $id      : Note ID
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'language'   => 'required|string|max:50',
            'content'    => 'required|string',
            'icon'       => 'nullable|string|max:10',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['icon'] = $validated['icon'] ?: '📝';
        $validated['sort_order'] = $validated['sort_order'] ?: 0;

        self::$cls->updateById($id, $validated);

        return redirect()->route('note.detail', $id)
            ->with('success', 'Đã cập nhật thành công!');
    }

    /**
     * Remove the specified note
     *
     * @param int $id : Note ID
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(int $id)
    {
        self::$cls->deleteById($id);
        return redirect()->route('note.index')
            ->with('success', 'Đã xóa ghi chú!');
    }
}
