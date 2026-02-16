<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Worker;
use App\Models\Feedback;
use App\Models\OrderComment;
use App\Models\BonusHistory;

class MasterProfileController extends Controller
{
    /**
     * Обзор
     */
    public function overview()
    {
        $user = auth()->user();

        // Находим запись мастера, связанную с текущим пользователем
        $worker = Worker::where('user_id', $user->id)->first();

        if (!$worker) {
            return view('profile.master.overview', [
                'activeCount'         => 0,
                'completedThisMonth'  => 0,
                'avgRating'           => null,
                'avgDurationDays'     => null,
                'upcomingOrders'      => [],
            ]);
        }

        // Все заказы, назначенные этому мастеру
        $ordersQuery = Order::with(['auto.model.brand', 'auto.user'])
            ->where('master_id', $worker->id);

        $now = now();

        $orders = $ordersQuery->get();

        // Активные заказы (в работе / ожидают)
        $activeStatuses = ['В работе', 'Ожидает'];
        $completedStatuses = ['Завершен', 'Завершена'];

        $activeCount = $orders->whereIn('customer_status', $activeStatuses)->count();

        $completedThisMonth = $orders
            ->whereIn('customer_status', $completedStatuses)
            ->filter(function ($order) use ($now) {
                return $order->date_of_visit &&
                    \Carbon\Carbon::parse($order->date_of_visit)->isSameMonth($now);
            })
            ->count();

        // Средняя оценка по опубликованным отзывам заказов этого мастера
        $avgRating = Feedback::whereHas('order', fn ($q) => $q->where('master_id', $worker->id))
            ->whereNotNull('date_public')
            ->whereNull('cause')
            ->avg('rating');

        $avgDurationDays = null;

        // Ближайшие заказы для таблицы
        $serviceLabels = [
            'ceramic'   => 'Керамическое покрытие',
            'polishing' => 'Полировка кузова',
            'cleaning'  => 'Химчистка салона',
            'protection'=> 'Защита стекол',
            'complex'   => 'Комплекс "Все включено"',
        ];

        // В таблицу «Ближайшие заказы» только активные (в работе / ожидают), без завершённых и отменённых
        $upcomingOrders = $orders
            ->whereIn('customer_status', $activeStatuses)
            ->filter(function ($order) {
                return $order->date_of_visit !== null;
            })
            ->sortBy(function ($order) {
                return $order->date_of_visit . ' ' . ($order->time_of_visit ?? '00:00:00');
            })
            ->take(5)
            ->map(function ($order) use ($serviceLabels) {
                $serviceCode = $order->service;
                $serviceLabel = $serviceLabels[$serviceCode] ?? ($serviceCode ?? 'Услуга не указана');

                $user = $order->auto->user;
                $client = $user
                    ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
                    : 'Неизвестный клиент';

                $vehicle = '';
                if ($order->auto) {
                    $brand = $order->auto->model && $order->auto->model->brand ? $order->auto->model->brand->name : '';
                    $model = $order->auto->model ? $order->auto->model->name : '';
                    $vehicle = trim($brand . ' ' . $model);
                }

                $dateTime = $order->date_of_visit . ' ' . substr($order->time_of_visit ?? '00:00:00', 0, 5);

                return [
                    'id'     => $order->id,
                    'client' => $client,
                    'service'=> $serviceLabel,
                    'vehicle'=> $vehicle,
                    'date'   => $dateTime,
                    'status' => $order->customer_status,
                    'phone'  => $user?->tel,
                    'email'  => $user?->email,
                    'total_cost' => $order->total_cost ?? 0,
                ];
            })
            ->values()
            ->all();

        // График загрузки на неделю: считаем количество заказов по дням текущей недели
        $startOfWeek = $now->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfWeek = $now->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);

        $weekDays = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        $weeklyWorkload = array_fill_keys($weekDays, 0);

        $ordersThisWeek = $orders->filter(function ($order) use ($startOfWeek, $endOfWeek) {
            if (!$order->date_of_visit) {
                return false;
            }
            $date = \Carbon\Carbon::parse($order->date_of_visit);
            return $date->between($startOfWeek, $endOfWeek);
        });

        foreach ($ordersThisWeek as $order) {
            $date = \Carbon\Carbon::parse($order->date_of_visit);
            $index = (int) $date->dayOfWeekIso; // 1 (Mon) - 7 (Sun)
            switch ($index) {
                case 1:
                    $weeklyWorkload['mon']++;
                    break;
                case 2:
                    $weeklyWorkload['tue']++;
                    break;
                case 3:
                    $weeklyWorkload['wed']++;
                    break;
                case 4:
                    $weeklyWorkload['thu']++;
                    break;
                case 5:
                    $weeklyWorkload['fri']++;
                    break;
                case 6:
                    $weeklyWorkload['sat']++;
                    break;
                case 7:
                    $weeklyWorkload['sun']++;
                    break;
            }
        }

        return view('profile.master.overview', [
            'activeCount'         => $activeCount,
            'completedThisMonth'  => $completedThisMonth,
            'avgRating'           => $avgRating,
            'avgDurationDays'     => $avgDurationDays,
            'upcomingOrders'      => $upcomingOrders,
            'weeklyWorkload'      => $weeklyWorkload,
        ]);
    }

    /**
     * Мое расписание
     */
    public function schedule()
    {
        return view('profile.master.schedule');
    }

    /**
     * Мои заказы
     */
    public function orders()
    {
        $user = auth()->user();
        $worker = Worker::where('user_id', $user->id)->first();

        if (!$worker) {
            return view('profile.master.orders', [
                'ordersData' => [
                    'active'    => [],
                    'completed' => [],
                ],
            ]);
        }

        $orders = Order::with(['auto.model.brand', 'auto.user'])
            ->where('master_id', $worker->id)
            ->get();

        $activeStatuses = ['В работе', 'Ожидает'];
        $completedStatuses = ['Завершен', 'Завершена'];

        $serviceLabels = [
            'ceramic'   => 'Керамическое покрытие',
            'polishing' => 'Полировка кузова',
            'cleaning'  => 'Химчистка салона',
            'protection'=> 'Защита стекол',
            'complex'   => 'Комплекс "Все включено"',
        ];

        $grouped = [
            'active'    => [],
            'completed' => [],
        ];

        foreach ($orders as $order) {
            $serviceCode = $order->service;
            $serviceLabel = $serviceLabels[$serviceCode] ?? ($serviceCode ?? 'Услуга не указана');

            $userModel = $order->auto->user ?? null;
            $client = $userModel
                ? trim(($userModel->first_name ?? '') . ' ' . ($userModel->last_name ?? ''))
                : 'Неизвестный клиент';

            $vehicle = '';
            if ($order->auto) {
                $brand = $order->auto->model && $order->auto->model->brand ? $order->auto->model->brand->name : '';
                $model = $order->auto->model ? $order->auto->model->name : '';
                $vehicle = trim($brand . ' ' . $model);
            }

            $dateTime = $order->date_of_visit
                ? $order->date_of_visit . ' ' . substr($order->time_of_visit ?? '00:00:00', 0, 5)
                : null;

            $item = [
                'id'         => $order->id,
                'client'     => $client,
                'service'    => $serviceLabel,
                'vehicle'    => $vehicle,
                'date'       => $dateTime,
                'status'     => $order->customer_status,
                'phone'      => $userModel?->tel,
                'email'      => $userModel?->email,
                'total_cost' => $order->total_cost ?? 0,
            ];

            if (in_array($order->customer_status, $activeStatuses, true)) {
                $grouped['active'][] = $item;
            } elseif (in_array($order->customer_status, $completedStatuses, true)) {
                $grouped['completed'][] = $item;
            } else {
                // по умолчанию считаем как активный
                $grouped['active'][] = $item;
            }
        }

        return view('profile.master.orders', [
            'ordersData' => $grouped,
        ]);
    }

    /**
     * Документы
     */
    public function documents()
    {
        return view('profile.master.documents');
    }

    /**
     * Настройки
     */
    public function settings()
    {
        return view('profile.master.settings');
    }

    /**
     * Комментарии к заказу (список)
     */
    public function comments(Order $order)
    {
        $user = auth()->user();
        $worker = Worker::where('user_id', $user->id)->first();

        if (!$worker || $order->master_id !== $worker->id) {
            abort(403);
        }

        $comments = $order->comments()
            ->orderBy('created_at')
            ->get()
            ->map(function (OrderComment $comment) {
                return [
                    'id'         => $comment->id,
                    'author'     => $comment->author_name,
                    'text'       => $comment->text,
                    'created_at' => $comment->created_at?->toIso8601String(),
                ];
            });

        return response()->json($comments);
    }

    /**
     * Создание комментария к заказу
     */
    public function storeComment(Request $request, Order $order)
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'max:2000'],
        ]);

        $user = auth()->user();
        $worker = Worker::where('user_id', $user->id)->first();

        if (!$worker || $order->master_id !== $worker->id) {
            abort(403);
        }

        $comment = OrderComment::create([
            'order_id'    => $order->id,
            'author_name' => method_exists($user, 'full_name') ? $user->full_name() : ($user->login ?? 'Мастер'),
            'text'        => $data['text'],
        ]);

        return response()->json([
            'id'         => $comment->id,
            'author'     => $comment->author_name,
            'text'       => $comment->text,
            'created_at' => $comment->created_at?->toIso8601String(),
        ], 201);
    }

    /**
     * Завершение заказа мастером
     */
    public function completeOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $user = auth()->user();
        $worker = Worker::where('user_id', $user->id)->first();
        if (!$worker || $order->master_id !== $worker->id) {
            abort(403);
        }

        // Фиксируем итоговую стоимость из ввода мастера
        $order->total_cost = $data['price'];

        // Обновляем статус
        $order->customer_status = 'Завершен';
        $order->save();

        // Сохраняем примечание как комментарий, если оно есть
        if (!empty($data['notes'])) {
            OrderComment::create([
                'order_id'    => $order->id,
                'author_name' => method_exists($user, 'full_name') ? $user->full_name() : ($user->login ?? 'Мастер'),
                'text'        => $data['notes'],
            ]);
        }

        // Начисляем бонусы клиенту за завершенный заказ по системе лояльности
        $client = $order->auto?->user;
        if ($client && $order->total_cost > 0) {
            BonusHistory::create([
                'user_id'       => $client->id,
                'order_id'      => $order->id,
                'operation_type'=> true, // начисление
                'bonus_count'   => (int) round($order->total_cost * 0.05), // 5% от суммы заказа
                'date_add'      => now(),
                'reason'        => 'Начисление за заказ #' . $order->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Заказ завершен',
            'order'   => [
                'id'         => $order->id,
                'status'     => $order->customer_status,
                'total_cost' => $order->total_cost,
            ],
        ]);
    }
}

