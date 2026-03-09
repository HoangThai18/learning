<?php
// phpcs:ignore
namespace App\Http\Web\Controller;

use App\Base\Controller;
use App\Http\Web\Repository\NoteRepository;

/**
 * BaseController
 *
 * Base controller for the Web module. Shares common data to all web views.
 *
 * @category Controller
 * @package  App\Http\Web\Controller
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class BaseController extends Controller
{
    /**
     * View namespace
     *
     * @var string
     */
    protected static $ns = 'web::';

    /**
     * Controller construct
     *
     * @return void
     */
    public function __construct()
    {
        $sidebarNotes = NoteRepository::getInstance()->getAll();
        $this->setViewShare([
            'sidebarNotes' => $sidebarNotes,
        ]);
    }
}
