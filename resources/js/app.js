import './bootstrap';

import { Html5Qrcode } from 'html5-qrcode';
import QRCode from 'qrcode';

const storageKey = 'smart-school-theme';

const themeLabels = () => document.querySelectorAll('[data-theme-label]');

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

const toastContainer = () => {
    let container = document.querySelector('[data-toast-container]');

    if (!container) {
        container = document.createElement('div');
        container.dataset.toastContainer = 'true';
        container.className = 'pointer-events-none fixed right-4 top-4 z-[60] flex w-[calc(100vw-2rem)] max-w-sm flex-col gap-3';
        document.body.appendChild(container);
    }

    return container;
};

const toastStyles = {
    success: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/40 dark:bg-emerald-950/40 dark:text-emerald-200',
    error: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/40 dark:bg-rose-950/40 dark:text-rose-200',
    warning: 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900/40 dark:bg-amber-950/40 dark:text-amber-200',
    info: 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-900/40 dark:bg-sky-950/40 dark:text-sky-200',
};

const showToast = ({ title = 'Smart School', message = '', variant = 'info' }) => {
    const node = document.createElement('div');
    node.className = `pointer-events-auto rounded-2xl border px-4 py-3 shadow-lg backdrop-blur-xl ${toastStyles[variant] ?? toastStyles.info}`;
    node.innerHTML = `
        <div class="flex items-start gap-3">
            <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/70 text-slate-900 shadow-sm dark:bg-slate-900/70 dark:text-white">
                <span class="text-sm font-semibold">!</span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold">${escapeHtml(title)}</p>
                <p class="mt-1 text-sm leading-6">${escapeHtml(message)}</p>
            </div>
            <button type="button" class="text-sm font-medium opacity-60 transition hover:opacity-100" aria-label="Dismiss">x</button>
        </div>
    `;

    const close = () => {
        node.classList.add('opacity-0', 'translate-y-2', 'transition', 'duration-200');
        setTimeout(() => node.remove(), 180);
    };

    node.querySelector('button')?.addEventListener('click', close);
    toastContainer().appendChild(node);

    setTimeout(close, 3500);
};

const escapeHtml = (value) =>
    String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

const applyTheme = (theme) => {
    document.documentElement.classList.toggle('dark', theme === 'dark');
    localStorage.setItem(storageKey, theme);
    themeLabels().forEach((node) => {
        node.textContent = theme === 'dark' ? 'Light' : 'Dark';
    });
};

const initTheme = () => {
    const stored = localStorage.getItem(storageKey);
    const preferred = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    applyTheme(stored ?? preferred);
};

const initSidebar = () => {
    const sidebar = document.querySelector('[data-sidebar]');
    const overlay = document.querySelector('[data-sidebar-overlay]');
    const toggles = document.querySelectorAll('[data-sidebar-toggle]');

    if (!sidebar || !overlay) {
        return;
    }

    const openSidebar = () => {
        sidebar.dataset.open = 'true';
        overlay.dataset.open = 'true';
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('pointer-events-none', 'opacity-0');
    };

    const closeSidebar = () => {
        sidebar.dataset.open = 'false';
        overlay.dataset.open = 'false';
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('pointer-events-none', 'opacity-0');
    };

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            if (sidebar.dataset.open === 'true') {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    });

    overlay.addEventListener('click', closeSidebar);

    if (window.matchMedia('(min-width: 1024px)').matches) {
        sidebar.dataset.open = 'true';
        overlay.dataset.open = 'false';
        sidebar.classList.remove('-translate-x-full');
    } else {
        closeSidebar();
    }
};

const initThemeToggle = () => {
    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(next);
        });
    });
};

const renderFlashToasts = () => {
    document.querySelectorAll('[data-page-toast]').forEach((node) => {
        showToast({
            variant: node.dataset.toastVariant || 'info',
            title: node.dataset.toastTitle || 'Smart School',
            message: node.dataset.toastMessage || '',
        });
        node.remove();
    });
};

const renderStudentQr = async () => {
    const mount = document.querySelector('[data-student-qr]');

    if (!mount) {
        return;
    }

    const token = mount.dataset.token;
    const label = mount.dataset.studentName || 'Smart School';

    mount.innerHTML = '<div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500 dark:border-slate-800 dark:bg-slate-900">Generating QR code...</div>';

    try {
        const dataUrl = await QRCode.toDataURL(token, {
            errorCorrectionLevel: 'M',
            margin: 1,
            width: 320,
            color: {
                dark: '#0f172a',
                light: '#ffffff',
            },
        });

        mount.innerHTML = `
            <div class="flex flex-col items-center gap-3">
                <img src="${dataUrl}" alt="QR Code ${escapeHtml(label)}" class="max-w-full rounded-2xl border border-slate-200 bg-white p-3 shadow-sm dark:border-slate-800">
                <p class="text-center text-xs text-slate-500 dark:text-slate-400">QR unik terenkripsi untuk ${escapeHtml(label)}</p>
            </div>
        `;
    } catch {
        mount.innerHTML = '<div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700 dark:border-rose-900/40 dark:bg-rose-950/40 dark:text-rose-200">QR code gagal dibuat.</div>';
    }
};

const scanAttendanceWithCamera = () => {
    const mount = document.getElementById('qr-reader');
    const scannerShell = document.querySelector('[data-qr-scanner]');

    if (!mount || !scannerShell) {
        return;
    }

    const feed = document.querySelector('[data-attendance-feed]');
    const scannerUrl = document.querySelector('[data-feed-url]')?.dataset.feedUrl ?? feed?.dataset.feedUrl ?? '';
    const scanUrl = scannerShell.dataset.scanUrl;
    const toggleButton = document.querySelector('[data-scanner-toggle]');
    const toggleLabel = document.querySelector('[data-scanner-toggle-label]');
    const statusBadge = document.querySelector('[data-scanner-status]');
    let scanner = null;
    let scannerReady = false;
    let scannerOn = false;
    let busy = false;
    let restartTimer = null;
    let lastCameraId = null;

    const postScan = async (token) => {
        const response = await fetch(scanUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({ token }),
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const message = data?.message || data?.errors?.token?.[0] || 'QR code tidak dapat diproses.';
            throw new Error(message);
        }

        return data;
    };

    const updateScannerState = (isRunning) => {
        if (toggleButton) {
            toggleButton.dataset.scannerState = isRunning ? 'on' : 'off';
        }

        if (toggleLabel) {
            toggleLabel.textContent = isRunning ? 'Stop Kamera' : 'Start Kamera';
        }

        if (statusBadge) {
            statusBadge.textContent = isRunning ? 'Live' : 'Paused';
            statusBadge.classList.toggle('opacity-70', !isRunning);
        }
    };

    const stopScanner = async () => {
        if (!scannerReady || !scannerOn) {
            updateScannerState(false);
            return;
        }

        try {
            await scanner.stop();
        } catch {
            // ignored
        }

        try {
            await scanner.clear();
        } catch {
            // ignored
        }

        scannerOn = false;
        updateScannerState(false);
    };

    const buildScannerConfig = () => ({
        fps: 10,
        qrbox: { width: 260, height: 260 },
        disableFlip: false,
    });

    const startScanner = async () => {
        if (scannerOn) {
            return;
        }

        if (!scanner) {
            scanner = new Html5Qrcode('qr-reader');
        }

        try {
            const cameras = await Html5Qrcode.getCameras();
            if (!cameras.length) {
                throw new Error('Tidak ada kamera yang tersedia.');
            }

            const preferredCamera = cameras.find((camera) => /back|rear|environment/i.test(camera.label)) ?? cameras[0];
            lastCameraId = preferredCamera.id;

            await scanner.start(
                { deviceId: { exact: preferredCamera.id } },
                buildScannerConfig(),
                async (decodedText) => {
                    if (busy) {
                        return;
                    }

                    busy = true;

                    try {
                        await stopScanner();
                    } catch {
                        // ignored
                    }

                    try {
                        const result = await postScan(decodedText);
                        showToast(result.toast ?? {
                            variant: 'success',
                            title: 'Absensi tersimpan',
                            message: result?.payload?.message ?? 'Absensi berhasil dicatat.',
                        });

                        window.dispatchEvent(new CustomEvent('smart-school:attendance-updated', {
                            detail: result.payload ?? null,
                        }));
                    } catch (error) {
                        showToast({
                            variant: 'error',
                            title: 'Scan gagal',
                            message: error.message || 'Tidak dapat memproses QR code.',
                        });
                    } finally {
                        clearTimeout(restartTimer);
                        restartTimer = window.setTimeout(async () => {
                            busy = false;
                            await startScanner();
                        }, 1600);
                    }
                },
                () => {
                    // Ignore transient decode noise while camera is live.
                },
            );

            scannerReady = true;
            scannerOn = true;
            updateScannerState(true);
        } catch (error) {
            scannerOn = false;
            updateScannerState(false);
            showToast({
                variant: 'error',
                title: 'Scanner gagal dimulai',
                message: error.message || 'Periksa izin kamera atau browser Anda.',
            });
        }
    };

    toggleButton?.addEventListener('click', async () => {
        clearTimeout(restartTimer);

        if (scannerOn) {
            busy = false;
            await stopScanner();
            showToast({
                variant: 'info',
                title: 'Kamera dihentikan',
                message: 'Webcam scanner telah dimatikan.',
            });
            return;
        }

        await startScanner();
        if (scannerOn) {
            showToast({
                variant: 'success',
                title: 'Kamera aktif',
                message: 'Scanner webcam siap digunakan.',
            });
        }
    });

    const restartButton = document.querySelector('[data-scanner-restart]');
    restartButton?.addEventListener('click', async () => {
        clearTimeout(restartTimer);
        busy = false;
        await stopScanner();
        await startScanner();
        showToast({
            variant: 'info',
            title: 'Kamera diaktifkan ulang',
            message: 'Scanner webcam telah dimulai kembali.',
        });
    });

    updateScannerState(false);

    if (scannerUrl) {
        const updateButton = async () => {
            try {
                const response = await fetch(scannerUrl, {
                    headers: {
                        Accept: 'application/json',
                    },
                });
                const data = await response.json();
                if (Array.isArray(data.recentAttendance)) {
                    renderAttendanceFeed(feed, data.recentAttendance);
                }
            } catch {
                // ignored
            }
        };

        window.addEventListener('smart-school:attendance-updated', updateButton);
        setInterval(updateButton, 4000);
    }
};

const renderAttendanceFeed = (feed, records) => {
    if (!feed) {
        return;
    }

    const empty = feed.querySelector('[data-empty-state]');
    if (empty) {
        empty.remove();
    }

    feed.innerHTML = records.length
        ? records.map((record) => `
            <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 p-4 dark:border-slate-800" data-attendance-row>
                <div>
                    <p class="font-medium text-slate-900 dark:text-white">${escapeHtml(record.name)}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">${escapeHtml(record.class || '-')} - ${escapeHtml(record.date || '')} ${escapeHtml(record.time || '')}</p>
                </div>
                <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold tracking-wide ${escapeHtml(record.statusClass)}">${escapeHtml(record.statusLabel)}</span>
            </div>
        `).join('')
        : '<p class="text-sm text-slate-500 dark:text-slate-400" data-empty-state>Belum ada data scan terbaru.</p>';
};

const updateRealtimeStats = (data) => {
    const present = document.querySelector('[data-realtime-present]');
    const late = document.querySelector('[data-realtime-late]');
    const attended = document.querySelector('[data-realtime-attended]');
    const pending = document.querySelector('[data-realtime-pending]');
    const attendedCount = document.querySelector('[data-realtime-attended-count]');
    const pendingCount = document.querySelector('[data-realtime-pending-count]');

    if (present && typeof data.presentToday !== 'undefined') {
        present.textContent = data.presentToday;
    }

    if (late && typeof data.lateToday !== 'undefined') {
        late.textContent = data.lateToday;
    }

    if (attended && typeof data.alreadyAttended !== 'undefined') {
        attended.textContent = data.alreadyAttended;
    }

    if (pending && typeof data.notAttendedYet !== 'undefined') {
        pending.textContent = data.notAttendedYet;
    }

    if (attendedCount && typeof data.alreadyAttended !== 'undefined') {
        attendedCount.textContent = data.alreadyAttended;
    }

    if (pendingCount && typeof data.notAttendedYet !== 'undefined') {
        pendingCount.textContent = data.notAttendedYet;
    }
};

const initDashboardPolling = () => {
    const feed = document.querySelector('[data-attendance-feed]');

    if (!feed) {
        return;
    }

    const feedUrl = feed.dataset.feedUrl;

    const refresh = async () => {
        try {
            const response = await fetch(feedUrl, {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            renderAttendanceFeed(feed, data.recentAttendance ?? []);
            updateRealtimeStats(data);
        } catch {
            // ignored
        }
    };

    refresh();
    window.addEventListener('smart-school:attendance-updated', refresh);
    setInterval(refresh, 5000);
};

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initSidebar();
    initThemeToggle();
    renderFlashToasts();
    renderStudentQr();
    scanAttendanceWithCamera();
    initDashboardPolling();
});
