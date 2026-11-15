/*
 * Componentes Alpine do tema Muvoke.
 * Substituem os composables/componentes Vue do layout antigo (useDropdown, Flash, Modal de login,
 * useEventClock, Swiper dos rankings, relógio da barra superior).
 */
document.addEventListener('alpine:init', function () {
    var pad = function (value) {
        return String(value).padStart(2, '0');
    };

    var refreshIcons = function () {
        Alpine.nextTick(function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    };

    /* ---------- Modal de login (lib/login.js) ---------- */
    Alpine.store('login', {
        open: false,

        show: function () {
            this.open = true;
            document.documentElement.style.overflow = 'hidden';

            Alpine.nextTick(function () {
                var field = document.getElementById('login-username');

                if (field) {
                    field.focus();
                }
            });
        },

        hide: function () {
            this.open = false;
            document.documentElement.style.overflow = '';
        },
    });

    window.openLogin = function () {
        Alpine.store('login').show();
    };

    /* ---------- Hora do servidor (TopBar.vue): Brasília, UTC−3 ---------- */
    function brasilia() {
        var now = new Date();

        return new Date(now.getTime() + now.getTimezoneOffset() * 60000 - 3 * 3600000);
    }

    Alpine.data('muvokeClock', function () {
        return {
            clock: '',

            init: function () {
                var self = this;
                var tick = function () {
                    var time = brasilia();

                    self.clock = pad(time.getHours()) + ':' + pad(time.getMinutes());
                };

                tick();
                setInterval(tick, 10000);
            },
        };
    });

    /* ---------- Toasts (Flash.vue) ---------- */
    Alpine.data('muvokeToasts', function (initial) {
        var kinds = {
            success: { label: 'Sucesso', color: 'text-emerald-400' },
            warning: { label: 'Atenção', color: 'text-amber-400' },
            error: { label: 'Erro', color: 'text-red-400' },
            info: { label: 'Informação', color: 'text-blue-400' },
        };

        return {
            toasts: [],
            duration: 4500,
            seq: 0,

            init: function () {
                var self = this;

                window.muvokeToast = function (kind, message) {
                    self.push(kind, message);
                };

                if (typeof window.toast !== 'function') {
                    window.toast = window.muvokeToast;
                }

                if (initial && initial.message) {
                    this.push(initial.type, initial.message);
                }
            },

            kind: function (type) {
                return kinds[type] || kinds.success;
            },

            push: function (type, message) {
                var self = this;
                var id = ++this.seq;

                message = String(message || '').trim();

                if (!message) {
                    return;
                }

                this.toasts.push({ id: id, type: Object.prototype.hasOwnProperty.call(kinds, type) ? type : 'success', message: message, visible: true });

                setTimeout(function () {
                    self.dismiss(id);
                }, this.duration);
            },

            dismiss: function (id) {
                var self = this;
                var toast = this.toasts.find(function (item) {
                    return item.id === id;
                });

                if (!toast) {
                    return;
                }

                toast.visible = false;

                setTimeout(function () {
                    self.toasts = self.toasts.filter(function (item) {
                        return item.id !== id;
                    });
                }, 200);
            },
        };
    });

    /* ---------- Eventos automáticos (layouts/events.js → useEventClock) ---------- */
    Alpine.data('muvokeEvents', function (daily, weekly) {
        var daysOfWeek = ['domingo', 'segunda', 'terça', 'quarta', 'quinta', 'sexta', 'sábado'];

        function toSeconds(hours, minutes, seconds) {
            return hours * 3600 + minutes * 60 + (seconds || 0);
        }

        function formatCountdown(diff, includeDays) {
            var days = Math.floor(diff / 86400);
            var rest = diff % 86400;
            var hours = Math.floor(rest / 3600);

            rest %= 3600;

            var minutes = Math.floor(rest / 60);
            var seconds = rest % 60;

            if (includeDays && days > 0) {
                return days + 'd ' + hours + 'h ' + minutes + 'm ' + seconds + 's';
            }

            return hours + ':' + pad(minutes) + ':' + pad(seconds);
        }

        function parseTime(value) {
            var text = String(Array.isArray(value) ? value[0] : (value == null ? '00:00' : value));
            var parts = text.split(':');

            return [Number(parts[0]) || 0, Number(parts[1]) || 0];
        }

        function clock(value) {
            var parts = parseTime(value);

            return pad(parts[0]) + ':' + pad(parts[1]);
        }

        function active(list) {
            return (Array.isArray(list) ? list : []).filter(function (event) {
                return event && event.active !== false && Array.isArray(event.times) && event.times.length > 0;
            });
        }

        return {
            daily: daily || [],
            weekly: weekly || [],
            dailyList: [],
            weeklyList: [],

            init: function () {
                var self = this;

                this.tick();
                setInterval(function () {
                    self.tick();
                }, 1000);
            },

            tick: function () {
                var now = brasilia();
                var current = toSeconds(now.getHours(), now.getMinutes(), now.getSeconds());
                var currentDay = now.getDay();

                this.dailyList = active(this.daily).map(function (event) {
                    var diff = null;
                    var at = event.times[0];
                    var i;

                    for (i = 0; i < event.times.length; i++) {
                        var parts = parseTime(event.times[i]);
                        var eventTime = toSeconds(parts[0], parts[1]);

                        if (eventTime > current) {
                            diff = eventTime - current;
                            at = event.times[i];
                            break;
                        }
                    }

                    if (diff === null) {
                        var first = parseTime(event.times[0]);

                        diff = toSeconds(first[0], first[1]) + 86400 - current;
                    }

                    return {
                        name: event.name,
                        kind: 'daily',
                        at: clock(at),
                        times: event.times.map(clock),
                        days: [],
                        dayName: '',
                        countdown: formatCountdown(diff, false),
                        diff: diff,
                    };
                });

                this.weeklyList = active(this.weekly)
                    .filter(function (event) {
                        return Array.isArray(event.days) && event.days.length > 0;
                    })
                    .map(function (event) {
                        var days = event.days.map(Number);
                        var nextEventDay = days.find(function (day) {
                            return day >= currentDay;
                        });

                        if (nextEventDay === undefined) {
                            nextEventDay = days[0];
                        }

                        var dayDiff = nextEventDay >= currentDay ? nextEventDay - currentDay : 7 - (currentDay - nextEventDay);
                        var nextDate = new Date(now);
                        var parts = parseTime(event.times[0]);

                        nextDate.setDate(now.getDate() + dayDiff);
                        nextDate.setHours(parts[0], parts[1], 0, 0);

                        var diff = Math.floor((nextDate - now) / 1000);

                        if (diff < 0) {
                            diff += 7 * 86400;
                        }

                        return {
                            name: event.name,
                            kind: 'weekly',
                            at: clock(event.times[0]),
                            times: event.times.map(clock),
                            days: days.map(function (day) {
                                return daysOfWeek[day] || '';
                            }),
                            dayName: daysOfWeek[nextEventDay] || '',
                            countdown: formatCountdown(diff, true),
                            diff: diff,
                        };
                    });
            },
        };
    });

    /* ---------- Carrossel de rankings da home (HomeRankings.vue / Swiper) ---------- */
    Alpine.data('muvokeCarousel', function (total) {
        return {
            total: total || 0,
            perView: 1,
            index: 0,

            init: function () {
                var self = this;
                var measure = function () {
                    self.perView = window.innerWidth >= 768 ? 2 : 1;
                    self.index = Math.min(self.index, Math.max(0, self.pages - 1));
                };

                measure();
                window.addEventListener('resize', measure);
            },

            get pages() {
                return Math.max(1, Math.ceil(this.total / this.perView));
            },

            get offset() {
                return this.index * this.perView * (100 / this.perView);
            },

            go: function (page) {
                this.index = Math.max(0, Math.min(this.pages - 1, page));
            },

            prev: function () {
                this.go(this.index - 1);
            },

            next: function () {
                this.go(this.index + 1);
            },
        };
    });

    /* ---------- Tooltip de item (ItemTip.vue): segue o mouse e não sai da tela ---------- */
    Alpine.data('muvokeTip', function () {
        return {
            show: false,
            posX: 0,
            posY: 0,
            last: null,

            enter: function (event) {
                var self = this;

                this.last = event;
                this.show = true;
                this.place(event);
                this.$nextTick(function () {
                    if (self.last) {
                        self.place(self.last);
                    }
                });
            },

            move: function (event) {
                this.last = event;
                this.place(event);
            },

            leave: function () {
                this.show = false;
            },

            place: function (event) {
                var margin = 12;
                var offset = 15;
                var box = this.$refs && this.$refs.tip;
                var width = box && box.offsetWidth ? box.offsetWidth : 320;
                var height = box && box.offsetHeight ? box.offsetHeight : 220;
                var x = event.clientX + offset;
                var y = event.clientY + offset;

                if (y + height + margin > window.innerHeight) {
                    y = Math.max(margin, event.clientY - height - offset);
                }

                if (x + width + margin > window.innerWidth) {
                    x = Math.max(margin, event.clientX - width - offset);
                }

                this.posX = x;
                this.posY = y;
            },
        };
    });

    /* ---------- Copiar comando (Info.vue) ---------- */
    Alpine.data('muvokeCopy', function () {
        return {
            copied: '',

            copy: function (text) {
                var self = this;

                if (!navigator.clipboard) {
                    return;
                }

                navigator.clipboard.writeText(text).then(function () {
                    self.copied = text;
                    setTimeout(function () {
                        if (self.copied === text) {
                            self.copied = '';
                        }
                    }, 1500);
                }).catch(function () {
                    self.copied = '';
                });
            },
        };
    });
});
