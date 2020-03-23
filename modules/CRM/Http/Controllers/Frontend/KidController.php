<?php

namespace Modules\CRM\Http\Controllers\Frontend;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\Content\Entities\Content;
use Modules\CRM\Entities\Transactions;
use App\User;
use Modules\Content\Http\Controllers\Frontend\TreeController;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    const DOCUMENTS_ID = 26;

    public function index()
    {
        if ($this->rodoCheck() != null) {
            return $this->rodoCheck();
        }
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        return self::display('crm::frontend.parent-area.index',
            [
                'kid' => $this->getKid(),
                'top' => TreeController::getTop()
            ]);
    }

    public function documents()
    {
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        $documents = Content::where('tree_id', self::DOCUMENTS_ID)->where('type', 'downloads')->get();
        return self::display('crm::frontend.parent-area.documents.index',
            [
                'kid' => $this->getKid(),
                'top' => TreeController::getTop(),
                'documents' => $documents
            ]);
    }

    public function rodoSubmit()
    {
        \Auth::user()->rodo_accept_date = \Carbon\Carbon::now();
        \Auth::user()->save();
        return redirect(route('frontend.parent-area.index', ['pl']));
    }

    public function rodoAcceptation()
    {
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        return self::display('crm::frontend.parent-area.rodo-acceptation',
            [
                'kid' => $this->getKid(),
                'top' => TreeController::getTop()
            ]);
    }

    public function transactions()
    {
        if ($this->rodoCheck() != null) {
            return $this->rodoCheck();
        }
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        $filter = session('parent-area.transactions.filter', []);
        $list = Transactions::where('kid_id', $kid->id)->orderBy('data_operacji', 'DESC')->where(function ($query) use ($filter) {
            $this->filterQuery($query, $filter);
        });
        return self::display('crm::frontend.parent-area.transactions',
            [
                'kid' => $this->getKid(),
                'balance' => $this->getBalance(Transactions::where('kid_id', $kid->id)->get()),
                'transactions' => $list->paginate('10'),
                'filter' => $filter,
                'top' => TreeController::getTop()
            ]);
    }

    public function opinions()
    {
        if ($this->rodoCheck() != null) {
            return $this->rodoCheck();
        }
        return self::display('crm::frontend.parent-area.opinions',
            [
                'kid' => $this->getKid(),
                'top' => TreeController::getTop()
            ]);
    }


    private function getKid($kidid = null)
    {
        if ($kidid == null) {
            $kidid = \Auth::user()->kid_id;
        }
        $kid = Kids::where('id', $kidid)->first();
        return $kid;
    }

    /**
     * @param $list
     * @return string
     */
    public function getBalance($list)
    {
        $balance = 0;
        foreach ($list as $item) {
            if ($item->wplata > 0) {
                $balance += $item->wplata;
            }
            if ($item->wyplata > 0) {
                $balance -= $item->wyplata;
            }
            $balance = round($balance, 2);
        }
        return number_format($balance, 2, '.', '');
    }

    /**
     * @param $query
     * @param $filter
     */
    public function filterQuery(&$query, $filter)
    {
        if (isset($filter['data_operacji_od'])) {
            $query->whereDate('data_operacji', '>=', $filter['data_operacji_od']);
        }
        if (isset($filter['data_operacji_do'])) {
            $query->whereDate('data_operacji', '<=', $filter['data_operacji_do']);
        }

    }

    /**
     * @param Request $request
     * @param $lang
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function filterSet(Request $request, $lang)
    {
        $filter = [];
        foreach ($request->get('filter', []) as $k => $v) {
            if ($v) {
                $filter[$k] = $v;
            }
        }
        session()->put('parent-area.transactions.filter', $filter);
        return redirect(route('frontend.parent-area.transactions', [$lang]));
    }

    /**
     * @param $lang
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function filterReset($lang)
    {
        session()->forget('parent-area.transactions.filter');
        return redirect(route('frontend.parent-area.transactions', [$lang]));
    }

    private function rodoCheck()
    {
        if (\Auth::user() && \Auth::user()->rodo_accept_date == null) {
            return redirect(route('frontend.parent-area.rodo-acceptation', ['pl']));
        } else {
            return null;
        }
    }
}
