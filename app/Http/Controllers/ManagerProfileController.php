<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Worker;

class ManagerProfileController extends Controller
{
    /**
     * Обзор
     */
    public function overview()
    {
        $orders = Order::with(['auto.model.brand', 'auto.user', 'master.user'])
            ->orderByDesc('date_of_visit')
            ->orderByDesc('time_of_visit')
            ->get();

        $serviceLabels = [
            'ceramic'   => 'Керамическое покрытие',
            'polishing' => 'Полировка кузова',
            'cleaning'  => 'Химчистка салона',
            'protection'=> 'Защита стекол',
            'complex'   => 'Комплекс "Все включено"',
        ];

        $newOrders = [];
        $newCount = 0;
        $waitingCount = 0;
        $turnoverThisMonth = 0;
        $availableMastersCount = 0;

        $now = now();

        // Список мастеров с пользователями
        $workers = Worker::with('user')->get();
        $availableMastersCount = $workers->count();

        foreach ($orders as $order) {
            // Статистика по статусам
            if (in_array($order->customer_status, ['Новая', 'Ожидает'], true)) {
                $newCount++;
            }
            if ($order->customer_status === 'Ожидает') {
                $waitingCount++;
            }

            // Оборот за текущий месяц по завершенным заявкам
            if (in_array($order->customer_status, ['Завершен', 'Завершена'], true)
                && $order->date_of_visit
                && \Carbon\Carbon::parse($order->date_of_visit)->isSameMonth($now)
            ) {
                $turnoverThisMonth += (int) ($order->total_cost ?? 0);
            }

            // Список "Новые заявки" для таблицы
            if (!in_array($order->customer_status, ['Новая', 'Ожидает'], true)) {
                continue;
            }

            $serviceCode = $order->service;
            $serviceLabel = $serviceLabels[$serviceCode] ?? ($serviceCode ?? 'Услуга не указана');

            $user = $order->auto?->user;
            $client = $user
                ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
                : 'Неизвестный клиент';

            $vehicle = '';
            if ($order->auto) {
                $brand = $order->auto->model && $order->auto->model->brand ? $order->auto->model->brand->name : '';
                $model = $order->auto->model ? $order->auto->model->name : '';
                $vehicle = trim($brand . ' ' . $model);
            }

            $dateTime = $order->date_of_visit . ' ' . ($order->time_of_visit ?? '10:00');

            $newOrders[] = [
                'id'      => $order->id,
                'service' => $serviceLabel,
                'vehicle' => $vehicle,
                'client'  => $client,
                'date'    => $dateTime,
            ];
        }

        // Ограничим вывод «новых заявок» до 5 последних
        $newOrders = array_slice($newOrders, 0, 5);

        return view('profile.manager.overview', [
            'newOrders'             => $newOrders,
            'newCount'              => $newCount,
            'waitingCount'          => $waitingCount,
            'turnoverThisMonth'     => $turnoverThisMonth,
            'availableMastersCount' => $availableMastersCount,
        ]);
    }

    /**
     * Расписание мастеров
     */
    public function schedule()
    {
        return view('profile.manager.schedule');
    }

    /**
     * Управление заявками
     */
    public function orders()
    {
        // Загружаем все заказы с привязкой к авто, пользователю и мастеру
        $orders = Order::with(['auto.model.brand', 'auto.user', 'master.user'])->get();

        // Мастера для выпадающего списка
        $workers = Worker::with('user')->get();

        $serviceLabels = [
            'ceramic'   => 'Керамическое покрытие',
            'polishing' => 'Полировка кузова',
            'cleaning'  => 'Химчистка салона',
            'protection'=> 'Защита стекол',
            'complex'   => 'Комплекс "Все включено"',
        ];

        $grouped = [
            'new'       => [],
            'assigned'  => [],
            'completed' => [],
            'rejected'  => [],
        ];

        foreach ($orders as $order) {
            // Маппинг статусов БД -> статусы UI
            $status = match ($order->customer_status) {
                'Новая', 'Ожидает'        => 'new',
                'В работе'                => 'assigned',
                'Завершен', 'Завершена'   => 'completed',
                'Отменен', 'Отменена'     => 'rejected',
                default                   => 'new',
            };

            $serviceCode = $order->service;
            $serviceLabel = $serviceLabels[$serviceCode] ?? ($serviceCode ?? 'Услуга не указана');

            $user = $order->auto?->user;
            $client = $user
                ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
                : 'Неизвестный клиент';

            $vehicle = '';
            if ($order->auto) {
                $brand = $order->auto->model && $order->auto->model->brand ? $order->auto->model->brand->name : '';
                $model = $order->auto->model ? $order->auto->model->name : '';
                $vehicle = trim($brand . ' ' . $model);
            }

            $dateTime = $order->date_of_visit . ' ' . ($order->time_of_visit ?? '10:00');

            $masterUser = $order->master?->user;
            $masterName = $masterUser
                ? trim(($masterUser->first_name ?? '') . ' ' . ($masterUser->last_name ?? ''))
                : null;

            $grouped[$status][] = [
                'id'            => $order->id,
                'service'       => $serviceLabel,
                'vehicle'       => $vehicle,
                'client'        => $client,
                'date'          => $dateTime,
                'status'        => $status,
                'master'        => $masterName,
                'reason'        => $order->rejection_reason,
                'reasonDetails' => $order->rejection_comment,
                'phone'         => $user?->tel,
                'email'         => $user?->email,
            ];
        }

        return view('profile.manager.orders', [
            'ordersData' => $grouped,
            'workers'    => $workers,
        ]);
    }

    /**
     * Документы
     */
    public function documents()
    {
        return view('profile.manager.documents');
    }

    /**
     * Отчеты
     */
    public function reports()
    {
        return view('profile.manager.reports');
    }

    /**
     * Настройки
     */
    public function settings()
    {
        return view('profile.manager.settings');
    }

    /**
     * Назначение мастера на заявку
     */
    public function assignMaster(Request $request, Order $order)
    {
        $data = $request->validate([
            'master_id' => ['required', 'exists:workers,id'],
            'notes'     => ['nullable', 'string', 'max:1000'],
        ]);

        $order->master_id = $data['master_id'];
        $order->customer_status = 'В работе';
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Мастер назначен',
            'order'   => [
                'id'     => $order->id,
                'status' => 'assigned',
            ],
        ]);
    }

    /**
     * Отклонение заявки
     */
    public function rejectOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'reason'  => ['required', 'string', 'max:50'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->customer_status   = 'Отменен';
        $order->rejection_reason  = $data['reason'];
        $order->rejection_comment = $data['details'] ?? null;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Заявка отклонена',
            'order'   => [
                'id'            => $order->id,
                'status'        => 'rejected',
                'reason'        => $order->rejection_reason,
                'reasonDetails' => $order->rejection_comment,
            ],
        ]);
    }

    /**
     * Перенос заявки
     */
    public function reschedule(Request $request, Order $order)
    {
        $data = $request->validate([
            'date'   => ['required', 'date'],
            'time'   => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $order->date_of_visit     = $data['date'];
        $order->time_of_visit     = $data['time'] . ':00';
        $order->reschedule_reason = $data['reason'];
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Запись перенесена',
            'order'   => [
                'id'   => $order->id,
                'date' => $order->date_of_visit . ' ' . substr($order->time_of_visit, 0, 5),
            ],
        ]);
    }
}

