<div class="container">
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <div class="heading-layout2 text-center mb-50">
                <h2 class="heading-subtitle">Our media Room</h2>
                <h3 class="heading-title">Recent News & Activities</h3>
            </div><!-- /heading -->
        </div><!-- /.col-xl-6 -->
    </div><!-- /.row -->
    <div class="news-carousel" x-data="{
        slides: <?php echo e(json_encode($slides)); ?>,
        visibleCount: 3,
        speed: 60, // pixels per second
        offset: 0,
        raf: null,
        slideWidth: 0,
        trackWidth: 0,
        updateVisible() {
            this.visibleCount = window.innerWidth < 768 ? 1 : (window.innerWidth < 992 ? 2 : 3)
        },
        calculate() {
            // account for CSS gap on the track so visible slides fit exactly
            const trackStyle = getComputedStyle(this.$refs.track)
            const gapPx = parseFloat(trackStyle.gap || trackStyle.columnGap || 0) || 0
            this.gap = gapPx
            const totalGap = gapPx * (this.visibleCount - 1)
            this.slideWidth = (this.$refs.container.clientWidth - totalGap) / this.visibleCount
            // trackWidth for one set (used for wrapping) must include gaps between slides
            this.trackWidth = (this.slideWidth + gapPx) * this.slides.length
            Array.from(this.$refs.track.children).forEach(el => el.style.minWidth = this.slideWidth + 'px')
        },
        setup() {
            this.updateVisible()
            this.$nextTick(() => {
                this.calculate()
                window.addEventListener('resize', () => {
                    this.updateVisible();
                    this.calculate()
                })
                this.start()
            })
        },
        start() {
            if (this.raf) cancelAnimationFrame(this.raf)
            let last = performance.now()
            const step = (now) => {
                const dt = (now - last) / 1000
                last = now
                this.offset += this.speed * dt
                if (this.offset >= this.trackWidth) this.offset -= this.trackWidth
                this.$refs.track.style.transform = `translateX(-${this.offset}px)`
                this.raf = requestAnimationFrame(step)
            }
            this.raf = requestAnimationFrame(step)
        },
        stop() {
            if (this.raf) {
                cancelAnimationFrame(this.raf);
                this.raf = null
            }
        },
        next() {
            const step = (this.slideWidth + (this.gap || 0)) * this.visibleCount
            this.offset += step
            if (this.offset >= this.trackWidth) this.offset -= this.trackWidth
            this.$refs.track.style.transform = `translateX(-${this.offset}px)`
        },
        prev() {
            const step = (this.slideWidth + (this.gap || 0)) * this.visibleCount
            this.offset -= step
            if (this.offset < 0) this.offset += this.trackWidth
            this.$refs.track.style.transform = `translateX(-${this.offset}px)`
        }
    }" x-init="setup()" @mouseenter="stop()" @mouseleave="start()">

        <template x-if="slides.length">
            <div class="relative overflow-hidden">
                <div x-ref="container" class="carousel-container">
                    <div x-ref="track" class="carousel-track">
                        <template x-for="(slide, i) in slides.concat(slides)" :key="i">
                            <div class="carousel-card">
                                <template x-if="slide.image">
                                    <img :src="slide.image" alt="" class="carousel-card-img" />
                                </template>
                                <h3 class="carousel-title" x-text="slide.title"></h3>
                                <p class="carousel-excerpt" x-text="slide.excerpt"></p>
                                <a class="carousel-link" :href="`/news/${slide.slug}`">Read more</a>
                            </div>
                        </template>
                    </div>
                </div>

                <button type="button" class="carousel-arrow left" @click="prev()" aria-label="Previous">‹</button>
                <button type="button" class="carousel-arrow right" @click="next()" aria-label="Next">›</button>
            </div>
        </template>

        <template x-if="!slides.length">
            <div class="p-4">No news found</div>
        </template>

    </div>
</div>
<?php /**PATH C:\Users\sunk_\Herd\acresal\resources\views/livewire/news-carousel.blade.php ENDPATH**/ ?>