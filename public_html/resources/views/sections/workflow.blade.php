@php
    $processSteps = [
        [
            'title' => 'Share the requirement',
            'text' => 'Origin, destination, cargo type, weight and timeline, by phone, email or the quotation form.',
            'icon' => 'M6.5 3.5h7l4 4v13h-11v-17Z M13.5 3.5v4h4M9 12h6M9 15.5h6',
        ],
        [
            'title' => 'Vehicle matched and placed',
            'text' => 'From the Tata Ace to container trucks, we confirm a vehicle sized to your load and place it for loading.',
            'icon' => 'M3 7h12v10H3z M15 10h4l3 3v4h-7z',
        ],
        [
            'title' => 'Loading and documentation',
            'text' => 'Vehicle readiness checked before loading, with e-way bill support and consignment paperwork prepared for dispatch.',
            'icon' => 'm12 3.5 7 2.6v5.4c0 4.1-2.7 7.2-7 9-4.3-1.8-7-4.9-7-9V6.1l7-2.6Z m8.8 11.8 2.1 2.1 4.5-4.6',
        ],
        [
            'title' => 'In-transit coordination',
            'text' => 'Route and delivery updates from one accountable operations team, backed by 24/7 operational support.',
            'icon' => 'M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z M12 12.2a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4Z',
        ],
        [
            'title' => 'Delivery and POD',
            'text' => 'Delivery confirmed with POD and E-POD, and MIS reporting so your team has a clear record of every movement.',
            'icon' => 'm5 12.5 4.2 4.2L19 7',
        ],
    ];
@endphp

<div class="svc-process ops-flow">
    <div class="container">
        <div class="svc-process__head">
            <div data-reveal>
                <p class="eyebrow">Operations workflow</p>
                <h3 class="ops-flow__title" id="svc-process-title">One accountable team, from enquiry to proof of delivery.</h3>
                <p class="svc-process__intro">Every service follows the same coordinated flow, so you always know who is handling your load.</p>
            </div>
        </div>

        <div class="ops-journey" data-journey style="--journey-steps: {{ count($processSteps) }};">
            <div class="ops-journey__status" aria-hidden="true">
                <span class="ops-journey__status-label">Journey progress</span>
                <span class="ops-journey__meter"><span class="ops-journey__meter-fill"></span></span>
                <span class="ops-journey__status-step">Step <strong data-journey-current>01</strong> / {{ str_pad((string) count($processSteps), 2, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="ops-journey__track">
                <div class="ops-journey__route" aria-hidden="true">
                    <span class="ops-journey__route-line"></span>
                    <span class="ops-journey__route-fill"></span>
                    <span class="ops-journey__truck">
                        <svg viewBox="0 0 32 24" fill="none" focusable="false">
                            <path d="M2.5 5.5h16v11.5h-16z" fill="currentColor" />
                            <path d="M18.5 9h5.6l4.4 4.6V17h-10z" fill="currentColor" opacity="0.82" />
                            <path d="M20.6 10.6h3l2.4 2.6h-5.4z" fill="#0c2442" />
                            <circle cx="8" cy="18.2" r="2.6" fill="#0c2442" stroke="currentColor" stroke-width="1.6" />
                            <circle cx="23.4" cy="18.2" r="2.6" fill="#0c2442" stroke="currentColor" stroke-width="1.6" />
                        </svg>
                    </span>
                </div>

                <ol class="ops-journey__steps" aria-label="Shipment process steps">
                    @foreach ($processSteps as $step)
                        <li class="journey-step" data-journey-step style="--step-index: {{ $loop->index }};">
                            <span class="journey-step__node" aria-hidden="true"><span></span></span>
                            <article class="journey-step__card">
                                <div class="journey-step__top">
                                    <span class="journey-step__num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="journey-step__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none"><path d="{{ $step['icon'] }}" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                    </span>
                                </div>
                                <h4>{{ $step['title'] }}</h4>
                                <p>{{ $step['text'] }}</p>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</div>
