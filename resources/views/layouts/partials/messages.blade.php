@php
    $messageTypes = [
        'success' => ['class' => 'alert-success', 'icon' => 'fa-check'],
        'info' => ['class' => 'alert-info', 'icon' => 'fa-info-circle'],
    ];
@endphp

@foreach ($messageTypes as $type => $config)
    @if (Session::get($type, false))
        <?php $data = Session::get($type); ?>
        @if (is_array($data))
            @foreach ($data as $msg)
                <div class="alert {{ $config['class'] }}" role="alert">
                    <i class="fa {{ $config['icon'] }}"></i>
                    {{ $msg }}
                </div>
            @endforeach
        @else
            <div class="alert {{ $config['class'] }}" role="alert">
                <i class="fa {{ $config['icon'] }}"></i>
                {{ $data }}
            </div>
        @endif
    @endif
@endforeach
