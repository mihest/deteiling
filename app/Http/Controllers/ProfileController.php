<?php

namespace App\Http\Controllers;

use App\Models\Auto;
use App\Models\AutoModel;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Order;
use App\Models\BonusHistory;
use App\Models\BonusProgram;
use App\Models\Feedback;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Разветвление кабинета по ролям
        $user = auth()->user();

        if ($user && $user->hasRole('manager')) {
            return redirect()->route('manager.overview');
        }
        if ($user && $user->hasRole('master')) {
            return redirect()->route('master.overview');
        }
        if ($user && $user->hasRole('content_manager')) {
            return redirect()->route('contentmanager.overview');
        }
        if ($user && $user->hasRole('admin')) {
            return redirect()->route('admin.overview');
        }

        $user = auth()->user();
        $active_orders = Order::whereHas('auto', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->whereIn('customer_status', ['В работе', 'Ожидает'])
            ->get();
        $orders = Order::whereHas('auto', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->whereIn('customer_status', ['Отменен', 'Завершен', 'Завершена'])
            ->with('feedbacks')
            ->get();

        // Заказы, по которым можно оставить отзыв (нет одобренного/на модерации отзыва)
        $ordersForReview = Order::whereHas('auto', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->whereIn('customer_status', ['Завершен', 'Завершена'])
            ->whereDoesntHave('feedbacks', fn ($q) => $q->whereNull('cause'))
            ->with('feedbacks')
            ->orderByDesc('date_of_visit')
            ->get();

        return view('profile.index', compact('active_orders', 'orders', 'ordersForReview'));
    }

    /**
     * Display a listing of the resource.
     */
    public function cars()
    {
        // показываем только завершенные заказы в истории машин
        $autos = Auto::where('user_id', auth()->id())
            ->with(['model.brand', 'color', 'orders' => function($query) {
                $query->where('customer_status', 'Завершен')
                    ->orderBy('date_of_visit', 'desc');
            }])
            ->get()
            ->map(function($auto) {
                $labels = [
                    'ceramic'   => 'Керамическое покрытие',
                    'polishing' => 'Полировка кузова',
                    'cleaning'  => 'Химчистка салона',
                    'protection'=> 'Защита стекол',
                    'complex'   => 'Комплекс "Все включено"',
                ];

                $lastOrder = $auto->orders->first();
                $services = $auto->orders->map(function($order) use ($labels) {
                    $serviceLabel = $labels[$order->service] ?? ($order->service ?? 'Услуга не указана');
                    return [
                        'date'    => \Carbon\Carbon::parse($order->date_of_visit)->format('d.m.Y'),
                        'service' => $serviceLabel,
                        'details' => $serviceLabel, // Можно расширить через list_services_in_orders
                        'cost'    => number_format($order->total_cost ?? 0, 0, '', ' ') . ' ₽',
                        'order_id'=> $order->id,
                    ];
                })->toArray();

                return [
                    'id'           => $auto->id,
                    'brand'        => $auto->model && $auto->model->brand ? $auto->model->brand->name : '',
                    'model'        => $auto->model ? $auto->model->name : '',
                    'year'         => $auto->year_release,
                    'color'        => $auto->color ? $auto->color->name : '',
                    'licensePlate' => $auto->state_registration_plate ?? '',
                    'lastVisit'    => $lastOrder ? \Carbon\Carbon::parse($lastOrder->date_of_visit)->format('d.m.Y') : null,
                    'services'     => $services,
                ];
            });

        return view('profile.client.cars', compact('autos'));
    }

    /**
     * Создание нового автомобиля (AJAX)
     */
    public function storeCar(Request $request)
    {
        $data = $request->validate([
            'brand'         => ['required', 'string', 'max:50'],
            'model'         => ['required', 'string', 'max:50'],
            'year'          => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'color'         => ['required', 'string', 'max:50'],
            'licensePlate'  => ['nullable', 'string', 'max:20'],
        ]);

        $user = $request->user();

        $brand = Brand::firstOrCreate(['name' => $data['brand']]);
        $model = AutoModel::firstOrCreate([
            'name'     => $data['model'],
            'brand_id' => $brand->id,
        ]);
        $color = Color::firstOrCreate(['name' => $data['color']]);

        $auto = Auto::create([
            'year_release'             => $data['year'],
            'color_id'                 => $color->id,
            'user_id'                  => $user->id,
            'model_id'                 => $model->id,
            'state_registration_plate' => $data['licensePlate'] ?? '',
        ]);

        return response()->json([
            'id'           => $auto->id,
            'brand'        => $brand->name,
            'model'        => $model->name,
            'year'         => $auto->year_release,
            'color'        => $color->name,
            'vin'          => null,
            'licensePlate' => $auto->state_registration_plate,
            'services'     => [],
        ], 201);
    }

    /**
     * Обновление автомобиля (AJAX)
     */
    public function updateCar(Request $request, Auto $auto)
    {
        // Проверяем владельца
        if ($auto->user_id !== $request->user()->id) {
            abort(403);
        }

        $data = $request->validate([
            'brand'         => ['required', 'string', 'max:50'],
            'model'         => ['required', 'string', 'max:50'],
            'year'          => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'color'         => ['required', 'string', 'max:50'],
            'licensePlate'  => ['nullable', 'string', 'max:20'],
        ]);

        $brand = Brand::firstOrCreate(['name' => $data['brand']]);
        $model = AutoModel::firstOrCreate([
            'name'     => $data['model'],
            'brand_id' => $brand->id,
        ]);
        $color = Color::firstOrCreate(['name' => $data['color']]);

        $auto->update([
            'year_release'             => $data['year'],
            'color_id'                 => $color->id,
            'model_id'                 => $model->id,
            'state_registration_plate' => $data['licensePlate'] ?? '',
        ]);

        return response()->json([
            'id'           => $auto->id,
            'brand'        => $brand->name,
            'model'        => $model->name,
            'year'         => $auto->year_release,
            'color'        => $color->name,
            'vin'          => null,
            'licensePlate' => $auto->state_registration_plate,
            'services'     => [], // История по-прежнему приходит при загрузке страницы
        ]);
    }

    /**
     * Удаление автомобиля (AJAX)
     */
    public function destroyCar(Request $request, Auto $auto)
    {
        if ($auto->user_id !== $request->user()->id) {
            abort(403);
        }

        // Нельзя удалять авто, у которого есть заказы
        if ($auto->orders()->exists()) {
            return response()->json([
                'message' => 'Нельзя удалить автомобиль, у которого есть заказы',
            ], 422);
        }

        $auto->delete();

        return response()->json([
            'message' => 'Автомобиль удалён',
        ]);
    }

    /**
     * Получить занятые слоты для выбранной даты и услуги
     */
    public function getOccupiedSlots(Request $request)
    {
        $data = $request->validate([
            'date'    => ['required', 'date'],
            'service' => ['required', 'string', 'max:255'],
        ]);

        $times = Order::whereDate('date_of_visit', $data['date'])
            ->where('service', $data['service'])
            ->where('customer_status', '!=', 'Отменен')
            ->pluck('time_of_visit')
            ->map(function ($t) {
                return substr($t, 0, 5); // HH:MM
            })
            ->values();

        return response()->json($times);
    }

    /**
     * Создать заказ из модалки "Новая запись"
     */
    public function storeOrder(Request $request)
    {
        $data = $request->validate([
            'auto_id'        => ['required', 'integer', 'exists:autos,id'],
            'service'        => ['required', 'string', 'max:255'],
            'date'           => ['required', 'date'],
            'time'           => ['required', 'date_format:H:i'],
            'privacyPolicy'  => ['accepted'],
        ]);

        $user = $request->user();

        // Проверяем, что авто принадлежит пользователю
        $auto = Auto::where('id', $data['auto_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Проверяем занятость тайм-слота для этой услуги
        $conflict = Order::whereDate('date_of_visit', $data['date'])
            ->where('time_of_visit', $data['time'] . ':00')
            ->where('service', $data['service'])
            ->where('customer_status', '!=', 'Отменен')
            ->exists();

        if ($conflict) {
            return response()->json([
                'message' => 'Этот слот уже занят для выбранной услуги',
            ], 422);
        }

        // Можно дополнительно подтянуть цену из справочника услуг
//        $servicePrice = Service::where('name', $data['service'])->value('price') ?? 0;

        $order = Order::create([
            'date_of_visit'   => $data['date'],
            'auto_id'         => $auto->id,
            'date_add_order'  => now()->toDateString(),
            'time_of_visit'   => $data['time'] . ':00',
            'service'         => $data['service'],
            'total_cost'      => 0,
            'customer_status' => 'Ожидает',
        ]);

        return response()->json([
            'id'         => $order->id,
            'date'       => \Carbon\Carbon::parse($order->date_of_visit)->format('d.m.Y'),
            'time'       => substr($order->time_of_visit, 0, 5),
            'service'    => $order->service,
            'status'     => $order->customer_status,
        ], 201);
    }

    /**
     * Display a listing of the resource.
     */
    public function bonuses()
    {
        // Получаем историю отсортированную по дате по возрастанию (от старых к новым)
        $bonusHistories = BonusHistory::where('user_id', auth()->id())
            ->with(['order' => function($query) {
                $query->with('auto.model.brand');
            }])
            ->orderBy('date_add', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // баланс
        $balance = auth()->user()->balance_bon;

        // Формируем данные для фронтенда с расчетом баланса на момент каждой операции
        $currentBalance = 0;
        $bonusData = $bonusHistories->map(function($history) use (&$currentBalance) {
            // Считаем баланс на момент этой операции
            if ($history->operation_type) {
                $currentBalance += $history->bonus_count;
            } else {
                $currentBalance -= $history->bonus_count;
            }

            $orderText = '';
            if ($history->order) {
                $orderText = '#' . $history->order->id . ' ' . ($history->order->service ?? 'Услуга не указана');
            } else {
                $orderText = $history->reason ?? 'Прочее';
            }

            return [
                'id' => $history->id,
                'date' => \Carbon\Carbon::parse($history->date_add)->format('d.m.Y'),
                'order' => $orderText,
                'accrued' => $history->operation_type ? $history->bonus_count : 0,
                'spent' => !$history->operation_type ? $history->bonus_count : 0,
                'balance' => $currentBalance,
            ];
        })->reverse()->values(); // Разворачиваем для отображения (от новых к старым)

        return view('profile.client.bonuses', [
            'bonusHistories' => $bonusData,
            'balance' => $balance,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function bonus_program()
    {
        $user = auth()->user();

        // 1. Все уровни программы лояльности
        $programs = BonusProgram::orderBy('from_sum_expenses', 'asc')->get();

        // 2. Текущий уровень пользователя
        $currentLevel = $user->bonus_program;   // уже есть связь bonus_program_id → BonusProgram

        // 3. Следующий уровень (если есть)
        $nextLevel = null;
        if ($currentLevel) {
            $nextLevel = BonusProgram::where('from_sum_expenses', '>', $currentLevel->from_sum_expenses)
                ->orderBy('from_sum_expenses', 'asc')
                ->first();
        }

        // 4. Сумма всех расходов пользователя (по заказам)
        $totalExpenses = Order::whereHas('auto', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->where('customer_status', '!=', 'Отменен')
            ->sum('total_cost');

        // 5. Процент прогресса до следующего уровня
        $progress = 0;
        $progressText = 'Достигнут максимальный уровень';

        if ($nextLevel) {
            $currentFrom = $currentLevel->from_sum_expenses;
            $nextFrom   = $nextLevel->from_sum_expenses;
            $spentInRange = $totalExpenses - $currentFrom;
            $rangeSize = $nextFrom - $currentFrom;

            if ($rangeSize > 0) {
                $progress = min(100, round(($spentInRange / $rangeSize) * 100, 1));
            }

            $progressText = number_format($spentInRange, 0, '', ' ') . ' ₽ из ' .
                number_format($rangeSize, 0, '', ' ') . ' ₽';
        } else if ($currentLevel) {
            // если это последний уровень
            $progress = 100;
            $progressText = 'Максимальный уровень достигнут';
        } else {
            // если вообще нет уровня (новичок)
            $firstLevel = BonusProgram::orderBy('from_sum_expenses', 'asc')->first();
            if ($firstLevel && $firstLevel->from_sum_expenses > 0) {
                $progress = min(100, round(($totalExpenses / $firstLevel->from_sum_expenses) * 100, 1));
                $progressText = number_format($totalExpenses, 0, '', ' ') . ' ₽ из ' .
                    number_format($firstLevel->from_sum_expenses, 0, '', ' ') . ' ₽';
            }
        }

        return view('profile.client.bonus_program', compact(
            'programs',
            'currentLevel',
            'nextLevel',
            'totalExpenses',
            'progress',
            'progressText'
        ));
    }

    /**
     * Display a listing of the resource.
     */
    public function reviews()
    {
        $user = auth()->user();

        // Отзывы текущего пользователя по его же авто
        $feedbacks = Feedback::whereHas('order.auto', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['order', 'order.auto.model.brand', 'manager', 'moderatedByUser'])
            ->orderByDesc('created_at')
            ->get();

        // Заказы для выпадающего списка — нет одобренного/на модерации отзыва
        $orders = Order::whereHas('auto', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->whereIn('customer_status', ['Завершен', 'Завершена'])
            ->whereDoesntHave('feedbacks', fn ($q) => $q->whereNull('cause'))
            ->orderByDesc('date_of_visit')
            ->get();

        return view('profile.client.reviews', compact('feedbacks', 'orders'));
    }

    /**
     * Создание отзыва клиентом (после завершения заказа).
     */
    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'integer'],
            'text'     => ['required', 'string', 'max:255'],
            'rating'   => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $user = auth()->user();
        $order = Order::whereHas('auto', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->whereIn('customer_status', ['Завершен', 'Завершена'])
            ->find($data['order_id']);

        if (!$order) {
            return response()->json(['message' => 'Заказ не найден или недоступен для отзыва.'], 404);
        }

        if ($order->feedbacks()->whereNull('cause')->exists()) {
            return response()->json(['message' => 'По этому заказу уже оставлен отзыв.'], 422);
        }

        $feedback = Feedback::create([
            'order_id' => $order->id,
            'text'     => $data['text'],
            'rating'   => $data['rating'],
        ]);

        return response()->json([
            'message'  => 'Отзыв отправлен на модерацию.',
            'feedback' => [
                'id'        => $feedback->id,
                'order_id'  => $feedback->order_id,
                'text'      => $feedback->text,
                'rating'    => $feedback->rating,
                'created_at'=> $feedback->created_at->toIso8601String(),
            ],
        ], 201);
    }

    /**
     * Display a listing of the resource.
     */
    public function documents()
    {
        return view('profile.client.documents');
    }

    /**
     * Display a listing of the resource.
     */
    public function settings()
    {
        return view('profile.client.settings');
    }

    /**
     * Обновление основных данных пользователя (ФИО, email, телефон)
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'userName'   => ['required', 'string', 'max:150'],
            'userEmail'  => ['required', 'email', 'max:50', 'unique:users,email,' . auth()->id()],
            'userPhone'  => ['required', 'string', 'max:20'],
            'privacyPolicy' => ['accepted'],
        ]);

        $user = auth()->user();

        // Разбираем ФИО из одной строки на фамилию, имя, отчество
        $name = trim($request->input('userName'));
        $parts = preg_split('/\s+/', $name);
        $lastName = $parts[0] ?? '';
        $firstName = $parts[1] ?? '';
        $patronymic = isset($parts[2]) ? implode(' ', array_slice($parts, 2)) : null;

        $user->last_name = $lastName;
        $user->first_name = $firstName;
        $user->patronymic = $patronymic;
        $user->email = $request->input('userEmail');
        $user->tel = $request->input('userPhone');
        $user->save();

        $settingsRoute = $user->hasRole('content_manager') ? 'contentmanager.settings' : 'profile.settings';
        return redirect()->route($settingsRoute)->with('status', 'Профиль обновлён');
    }

    /**
     * Смена пароля
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Текущий пароль указан неверно'])->withInput();
        }

        $user->password = $request->input('new_password');
        $user->save();

        $settingsRoute = $user->hasRole('content_manager') ? 'contentmanager.settings' : 'profile.settings';
        return redirect()->route($settingsRoute)->with('status', 'Пароль успешно изменён');
    }

    /**
     * Обновление аватара пользователя
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        $user = auth()->user();

        // Удаляем старый файл, если он был
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        $url = asset('storage/' . $path);

        if ($request->wantsJson()) {
            return response()->json(['url' => $url]);
        }

        return redirect()->route('profile.settings');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
