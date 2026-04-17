<section class="climate-forecast-section" style="padding: 20px 0; background-color: #f8fafb;">
    <div class="container">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current && isset($current['temperature_2m'])): ?>
            <?php
                $weather = $this->getWeatherInfo($current['weather_code']);
                $date = \Carbon\Carbon::parse($current['time'])->format('l, F j, Y');
            ?>
            <div class="weather-card"
                style="max-width: 900px; margin: 0 auto; background: #ffffff; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.08); overflow: hidden; padding: 50px;">
                <!-- Header -->
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
                    <h2 style="font-size: 36px; font-weight: 800; color: #0a3622; margin: 0; line-height: 1.2;">
                        Abuja Climate Insight
                    </h2>
                    <div style="text-align: right;">
                        <p style="color: #6b7280; font-weight: 500; margin: 0;"><?php echo e($date); ?></p>
                        <div
                            style="display: flex; items-center; justify-content: flex-end; color: #198754; font-weight: 600; margin-top: 5px;">
                            <i class="fas fa-map-marker-alt"
                                style="margin-right: 8px; font-size: 14px; margin-top: 4px;"></i>
                            <span>Abuja FCT, Nigeria</span>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div style="border-top: 1px solid #f3f4f6; margin-bottom: 40px;"></div>

                <!-- Main Content -->
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); align-items: center; margin-bottom: 50px;">
                    <div style="display: flex; align-items: center; gap: 30px;">
                        <span style="font-size: 100px; font-weight: 900; color: #0a3622; letter-spacing: -4px;">
                            <?php echo e(round($current['temperature_2m'])); ?>°
                        </span>
                        <div>
                            <h3 style="font-size: 28px; font-bold text-gray-800; margin-bottom: 5px; color: #1f2937;">
                                <?php echo e($weather['text']); ?>

                            </h3>
                            <p style="color: #6b7280; font-weight: 500; margin: 0;">
                                High: <?php echo e(round($daily['temperature_2m_max'][0])); ?>° | Low:
                                <?php echo e(round($daily['temperature_2m_min'][0])); ?>°
                            </p>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: flex-end;">
                        <div
                            style="position: relative; width: 140px; height: 140px; display: flex; align-items: center; justify-content: center;">
                            <!-- Weather Icon Illustration -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($weather['icon'] == 'sun'): ?>
                                <i class="fas fa-sun"
                                    style="color: #fbbf24; font-size: 100px; filter: drop-shadow(0 10px 15px rgba(251, 191, 36, 0.3));"></i>
                            <?php elseif($weather['icon'] == 'cloud-sun'): ?>
                                <div style="position: relative;">
                                    <i class="fas fa-sun"
                                        style="color: #fb923c; font-size: 70px; position: absolute; top: -15px; right: -15px; filter: drop-shadow(0 5px 10px rgba(251, 146, 60, 0.2));"></i>
                                    <i class="fas fa-cloud"
                                        style="color: #f97316; opacity: 0.9; font-size: 90px; position: relative; z-index: 1; filter: drop-shadow(0 10px 15px rgba(249, 115, 22, 0.3));"></i>
                                </div>
                            <?php elseif($weather['icon'] == 'cloud'): ?>
                                <i class="fas fa-cloud"
                                    style="color: #9ca3af; font-size: 100px; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));"></i>
                            <?php else: ?>
                                <i class="fas fa-<?php echo e($weather['icon']); ?>"
                                    style="color: #60a5fa; font-size: 100px; filter: drop-shadow(0 10px 15px rgba(96, 165, 250, 0.3));"></i>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Metrics Grid -->
                <style>

                </style>
                <div class="metrics-container" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                    <!-- Humidity -->
                    <div class="metric-card">
                        <div class="metric-icon-box">
                            <i class="fas fa-tint" style="color: #16a34a; font-size: 20px;"></i>
                        </div>
                        <div>
                            <p
                                style="font-size: 10px; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                Humidity</p>
                            <p style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0;">
                                <?php echo e($current['relative_humidity_2m']); ?>%</p>
                        </div>
                    </div>

                    <!-- Wind -->
                    <div class="metric-card">
                        <div class="metric-icon-box">
                            <i class="fas fa-wind" style="color: #16a34a; font-size: 20px;"></i>
                        </div>
                        <div>
                            <p
                                style="font-size: 10px; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                Wind</p>
                            <p style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0;">
                                <?php echo e($current['wind_speed_10m']); ?> km/h</p>
                        </div>
                    </div>

                    <!-- UV Index -->
                    <div class="metric-card">
                        <div class="metric-icon-box">
                            <i class="fas fa-sun" style="color: #16a34a; font-size: 20px;"></i>
                        </div>
                        <div>
                            <p
                                style="font-size: 10px; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                                UV Index</p>
                            <p style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0;">
                                <?php echo e(number_format($daily['uv_index_max'][0], 1)); ?>

                                <span style="font-size: 14px; font-weight: 600; margin-left: 4px;">
                                    (<?php echo e($daily['uv_index_max'][0] > 7 ? 'High' : ($daily['uv_index_max'][0] > 3 ? 'Moderate' : 'Low')); ?>)
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div style="max-width: 900px; margin: 0 auto; padding: 50px 0; text-align: center;">
                <div
                    style="background: #fef2f2; color: #dc2626; padding: 40px; border-radius: 30px; border: 1px solid #fee2e2;">
                    <i class="fas fa-exclamation-circle" style="font-size: 40px; margin-bottom: 20px;"></i>
                    <h4 style="font-size: 20px; font-weight: 700; margin-bottom: 10px;">Service Temporarily Unavailable
                    </h4>
                    <p style="margin: 0;">Unable to load climate forecast at this time. Please check your connection or
                        try again later.</p>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</section>
<?php /**PATH C:\Users\sunk_\Herd\acresal\resources\views/components/climate-forecast-section.blade.php ENDPATH**/ ?>