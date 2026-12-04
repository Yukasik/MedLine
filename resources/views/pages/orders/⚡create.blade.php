<?php

use App\Models\Order;
use App\Models\Doctor;
use App\Models\Status;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Запись к врачу')] class extends Component
{
    public string $specialization = '';
    public string $doctor = '';
    public string $date = '';
    public string $time = '';
    public string $reason = '';
    public string $payment = '';

    public function updatedSpecialization(): void
    {
        $this->doctor = '';
    }

    protected function rules(): array
    {
        return [
            'specialization' => [
                'required',
                Rule::in(Order::SPECIALIZATIONS),
            ],

            'doctor' => [
                'required',
                Rule::exists('doctors', 'name')
                    ->where('specialization', $this->specialization),
            ],

            'date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'time' => [
                'required',
                'date_format:H:i',
                'regex:/^(09|1[0-7]):(00|30)$|^18:00$/',
                Rule::unique('orders', 'time')
                    ->where('doctor', $this->doctor)
                    ->where('date', $this->date),
            ],

            'reason' => [
                'required',
                'string',
                'max:1000',
            ],

            'payment' => [
                'required',
                Rule::in(Order::PAYMENTS),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'time.regex' => 'Клиника работает с 09:00 до 18:00. Выберите время с шагом 30 минут.',
            'time.unique' => 'Это время у выбранного врача уже занято. Выберите другое время.',
        ];
    }

    public function with(): array
    {
        return [
            'doctors' => Doctor::where(
                'specialization',
                $this->specialization
            )->get(),
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        $data['status_id'] = Status::where(
            'title',
            Status::NEW
        )->value('id');

        auth()->user()->orders()->create($data);

        session()->flash(
            'success',
            'Вы записаны на приём. Статус записи — «новая».'
        );

        $this->redirectRoute('orders.index', navigate: true);
    }
};
?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">
        Запись к врачу
    </flux:heading>

    <flux:subheading class="mb-6">
        Заполните форму — менеджер клиники подтвердит запись.
    </flux:subheading>

    <form wire:submit="save" class="grid gap-6 sm:grid-cols-2">

        <flux:select
            wire:model.live="specialization"
            label="Специализация"
            required>
            <flux:select.option value="">
                Выберите специализацию
            </flux:select.option>

            @foreach (Order::SPECIALIZATIONS as $item)
            <flux:select.option :value="$item">
                {{ $item }}
            </flux:select.option>
            @endforeach
        </flux:select>

        <flux:select
            wire:model="doctor"
            label="Врач"
            required>
            <flux:select.option value="">
                Выберите врача
            </flux:select.option>

            @foreach ($doctors as $item)
            <flux:select.option :value="$item->name">
                {{ $item->name }}
            </flux:select.option>
            @endforeach
        </flux:select>

        <flux:input
            wire:model="date"
            type="date"
            label="Дата приёма"
            :min="now()->toDateString()"
            required />

        <div>
            <flux:select wire:model="time" label="Время приёма" required>
                <flux:select.option value="">Выберите время</flux:select.option>

                @foreach (range(9, 17) as $hour)
                <flux:select.option value="{{ sprintf('%02d:00', $hour) }}">
                    {{ sprintf('%02d:00', $hour) }}
                </flux:select.option>

                <flux:select.option value="{{ sprintf('%02d:30', $hour) }}">
                    {{ sprintf('%02d:30', $hour) }}
                </flux:select.option>
                @endforeach

                <flux:select.option value="18:00">18:00</flux:select.option>
            </flux:select>

            <p class="mt-1 text-sm text-zinc-500">
                Время работы клиники: с 09:00 до 18:00.
                Запись доступна каждые 30 минут.
            </p>
        </div>

        <flux:textarea
            wire:model="reason"
            label="Причина обращения"
            rows="3"
            class="sm:col-span-2"
            required
            placeholder="Кратко опишите жалобы" />

        <flux:radio.group
            wire:model="payment"
            label="Способ оплаты"
            class="sm:col-span-2">
            @foreach (Order::PAYMENTS as $item)
            <flux:radio :value="$item" :label="$item" />
            @endforeach
        </flux:radio.group>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button
                :href="route('orders.index')"
                wire:navigate>
                Отмена
            </flux:button>

            <flux:button type="submit" variant="primary">
                Записаться
            </flux:button>
        </div>

    </form>
</section>