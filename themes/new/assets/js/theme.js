/* Componentes Alpine do tema: notificações (toast) e contagem regressiva dos eventos. */
document.addEventListener('alpine:init', function () {
    var refreshIcons = function () {
        Alpine.nextTick(function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    };

    /*
     * Toasts: Alpine.store('toast').push('success' | 'error' | 'warning' | 'info', 'mensagem')
     * ou, fora do Alpine, window.toast('error', 'mensagem').
     */
    Alpine.store('toast', {
        items: [],
        seq: 0,

        push: function (type, message, timeout) {
            var id = ++this.seq;
            var self = this;

            this.items.push({ id: id, type: type || 'info', message: String(message || ''), visible: true, sticky: timeout === 0 });
            refreshIcons();

            if (timeout !== 0) {
                setTimeout(function () { self.dismiss(id); }, timeout || 6000);
            }

            return id;
        },

        dismiss: function (id) {
            var self = this;
            var item = this.items.find(function (toast) { return toast.id === id; });

            if (!item) {
                return;
            }

            item.visible = false;
            setTimeout(function () {
                self.items = self.items.filter(function (toast) { return toast.id !== id; });
            }, 300);
        }
    });

    window.toast = function (type, message, timeout) {
        return Alpine.store('toast').push(type, message, timeout);
    };

    /*
     * Lista de eventos automáticos: cada linha mostra o próximo horário e a contagem até ele.
     * Quando um horário passa, a linha pula sozinha para o seguinte e a lista se reordena.
     * soon = faltam 5 minutos ou menos (o timer acende em azul).
     */
    Alpine.data('eventSchedule', function (events, serverNow, today, tomorrow) {
        var weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
        var offset = serverNow - Math.floor(Date.now() / 1000);
        var pad = function (value) { return String(value).padStart(2, '0'); };
        var format = function (diff) {
            var days = Math.floor(diff / 86400);
            var clock = pad(Math.floor((diff % 86400) / 3600)) + ':' + pad(Math.floor((diff % 3600) / 60)) + ':' + pad(diff % 60);

            return days > 0 ? days + 'd ' + clock : clock;
        };

        return {
            open: {},
            rows: [],
            now: serverNow,
            timer: null,

            init: function () {
                var self = this;

                this.tick();
                this.timer = setInterval(function () { self.tick(); }, 1000);
            },

            destroy: function () {
                clearInterval(this.timer);
            },

            tick: function () {
                var now = Math.floor(Date.now() / 1000) + offset;

                this.now = now;
                this.rows = (events || []).map(function (event) {
                    var next = event.occurrences.find(function (o) { return o.t > now; }) || null;
                    var diff = next ? next.t - now : null;

                    return {
                        key: event.type + ':' + event.name,
                        event: event,
                        next: next,
                        day: next ? (next.date === today ? 'Hoje' : (next.date === tomorrow ? 'Amanhã' : weekdays[next.dow])) : '',
                        countdown: diff === null ? '--:--:--' : format(diff),
                        soon: diff !== null && diff <= 300
                    };
                }).sort(function (a, b) {
                    return (a.next ? a.next.t : Infinity) - (b.next ? b.next.t : Infinity);
                });
            },

            toggle: function (key) {
                this.open[key] = !this.open[key];
            },

            /* Estado do horário dentro da linha expandida: next | past | idle. */
            chip: function (row, time) {
                if (row.next && row.next.time === time && (row.event.type === 'weekly' || row.next.date === today)) {
                    return 'next';
                }

                var now = this.now;
                var passed = row.event.type === 'daily' && row.event.occurrences.some(function (o) {
                    return o.date === today && o.time === time && o.t <= now;
                });

                return passed ? 'past' : 'idle';
            }
        };
    });

    /* Contagem regressiva de um evento: startsAt e serverNow em segundos (unix), duration em segundos. */
    Alpine.data('eventCountdown', function (startsAt, duration, serverNow) {
        var pad = function (value) { return String(value).padStart(2, '0'); };

        return {
            state: 'soon',
            label: '',
            offset: (serverNow || 0) ? serverNow - Math.floor(Date.now() / 1000) : 0,
            timer: null,

            init: function () {
                var self = this;

                this.tick();
                this.timer = setInterval(function () { self.tick(); }, 1000);
            },

            destroy: function () {
                clearInterval(this.timer);
            },

            tick: function () {
                var diff = startsAt - (Math.floor(Date.now() / 1000) + this.offset);

                if (diff > 0) {
                    var days = Math.floor(diff / 86400);
                    var clock = pad(Math.floor((diff % 86400) / 3600)) + ':' + pad(Math.floor((diff % 3600) / 60)) + ':' + pad(diff % 60);

                    this.state = 'soon';
                    this.label = days > 0 ? days + 'd ' + clock : clock;
                } else if (diff > -duration) {
                    this.state = 'live';
                    this.label = 'Em andamento';
                } else {
                    this.state = 'ended';
                    this.label = 'Encerrado';
                    clearInterval(this.timer);
                }
            }
        };
    });
});
