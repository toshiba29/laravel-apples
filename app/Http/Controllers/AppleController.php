<?php

namespace App\Http\Controllers;

use App\Models\Apple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppleController extends Controller
{
    /**
     * Summary of index
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        $query = Apple::query();

        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        if ($request->filled('grow_up')) {
            $query->where('grow_up', $request->grow_up);
        }

        if($request->filled('fall')) {
            $query->where('fall', $request->fall);
        }

        if($request->filled('eat_percent')) {
            $query->where('eat_percent', $request->eat_percent);
        }

        if($request->filled('color')) {
            $query->where('color', 'like', '%' . $request->color . '%');
        }

        $apples = $query->paginate(15)->appends($request->query());
        
        return view('apples.index', compact('apples'));
    }

    /**
     * Summary of create
     * @return \Illuminate\Http\RedirectResponse
     */     
    public function create()
    {
        $appleCount = mt_rand(1, Apple::CREATE_COUNT_MAX);
        $colors = Apple::COLORS;

        for($i = 0; $i <= $appleCount; $i++) {
            $color = $colors[mt_rand(0, 2)];
            $date = mt_rand(1,intval(date('d')));
            $month = mt_rand(1, intval(date('m')));
            if ($date == date('d') && $month == date('m')){
                $hours = mt_rand(0, intval(date('H')));
                $minutes = mt_rand(0, intval(date('i')));
                $sec = 0;
            } else {
                $hours = mt_rand(0, 24);
                $minutes = mt_rand(0, 59);
                $sec = mt_rand(0, 59);
            }
            DB::table('apples')->insert([
                'color' => $color,
                'grow_up' => date("Y-m-d H:i:s",
                    mktime($hours,
                        $minutes,
                        $sec,
                        $month,
                        $date,
                        intval(date('Y')))),
                'eat_percent' => 0
            ]);
        }

        return redirect()->route('apples.index', ['page' => request()->query()['page'] ?? 1]);
    }

    /**
     * Summary of eat
     * @param Request $request
     * @return array{"eat_percent": array, id: array|string|null, message: string, status: string|array{"eat_percent": int, id: array|string|null, message: string, status: string}|array{"eat_percent": mixed|\decimal|null, id: array|string|null, message: string, status: string}|\Illuminate\Http\RedirectResponse}
     */
    public function eat(Request $request)
    {
        $id = $request->query('id');
        $model = $this->findModel($id);
        $eatPercent = $model->eat_percent + $request->post('eat_percent');
        if ($eatPercent < 0 || $eatPercent > 100) {
            return [
                'message' => 'Ну и как вы себе это представляете?',
                'eat_percent' => $model->eat_percent,
                'id' => $id,
                'status' => 'error'];
        }
        if ($eatPercent == 100) {
            $this->findModel($id)->delete();
            return redirect()->route('apples.index', ['page' =>  request()->query()['page'] ?? 1]);
        }
        if ($model->fall === null) {
            return [
                'message' => 'Сначала сорвите яблоко',
                'eat_percent' => $model->eat_percent,
                'id' => $id,
                'status' => 'error'];
        }
        if($model->checkIfBed($id)) {
            return [
                'message' => 'Фу, это яблоко уже испорчено!',
                'eat_percent' => $model->eat_percent,
                'id' => $id,
                'status' => 'error'];
        }
        Apple::where('id', $id)->update(['eat_percent' => $eatPercent]);
        $model = $this->findModel($id);
        if ($model->eat_percent == $eatPercent) {
            return [
                'message' => 'Приятного аппетита!',
                'eat_percent' => $eatPercent,
                'id' => $id,
                'status' => 'success'];
        }

        return [
            'message' => 'Что-то пошло не так!',
            'eat_percent' => 0,
            'id' => $id,
            'status' => 'error'];
    }

    /**
     * Сорвать яблоко
     * 
     * @param Request $request
     * @return array
     */
    public function pick(Request $request)
    {
        $id = $request->query('id');
        $model = $this->findModel($id);
        if ($model->fall === null) {
            $fall = date('Y-m-d H:i:s');
            Apple::where('id', $id)->update(['fall' => $fall]);
            $model = $this->findModel($id);
            if ($model->fall !== null) {
                return [
                    'message' => 'Можете есть это яблоко',
                    'fall' => $model->fall->diffForHumans(),
                    'id' => $model->id,
                    'status' => 'success'];
            }
        } else {
            return [
                'message' => 'Нельзя сорвать уже сорванное яблоко',
                'fall' => $model->fall->diffForHumans(),
                'id' => $model->id,
                'status' => 'error'];
        }

        return [
            'message' => 'Что-то пошло не так',
            'fall' => null,
            'id' => $id,
            'status' => 'error'];
    }

    /**
     * Потрясти дерево
     * @return \yii\web\Response
     */
    public function fall()
    {
        $fallCount = mt_rand(1, Apple::FALL_COUNT_MAX);
        DB::table('apples')
            ->whereNull('fall')
            ->inRandomOrder()
            ->limit($fallCount)
            ->update(['fall' => now()]);

        return redirect()->route('apples.index', ['page' => 1]);
    }

     /**
      * Summary of delete
      * @return \Illuminate\Http\RedirectResponse
      */
    public function delete()
    {
        $model = new Apple();
        $model->deleteBed();

        return redirect()->route('apples.index');
    }

    /**
     * Summary of findModel
     * @param mixed $id
     * @throws NotFoundHttpException
     * @return Apple|\Illuminate\Database\Eloquent\Collection<int, Apple>|\stdClass|null
     */ 
    private function findModel($id)
    {
        if (($model = Apple::find($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}
