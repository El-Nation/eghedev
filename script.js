document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll Reveal Observer
    const revealElements = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -24px 0px' });

        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('active'));
    }

    // 2. Sticky Header Scroll State
    const header = document.getElementById('siteHeader');
    const syncHeaderState = () => {
        if (!header) return;
        header.classList.toggle('scrolled', window.scrollY > 24);
    };
    syncHeaderState();
    window.addEventListener('scroll', syncHeaderState, { passive: true });

    // 3. Mobile Hamburger Menu Control
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');

    const closeMobileMenu = () => {
        if (!hamburger || !mobileMenu) return;
        hamburger.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', 'false');
        mobileMenu.classList.remove('active');
        mobileMenu.setAttribute('aria-hidden', 'true');
    };

    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('active');
            hamburger.classList.toggle('is-open', isOpen);
            hamburger.setAttribute('aria-expanded', String(isOpen));
            mobileMenu.setAttribute('aria-hidden', String(!isOpen));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMobileMenu();
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) closeMobileMenu();
        });
    }

    // 4. Smooth Anchor Scrolling
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href^="#"]');
        if (!anchor) return;

        const href = anchor.getAttribute('href');
        if (!href || href === '#') return;

        const target = document.querySelector(href);
        if (!target) return;

        e.preventDefault();
        closeMobileMenu();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    // 5. Interactive Consultation Booking Calendar ("Select a Day")
    const calMonthLabel = document.getElementById('calMonthLabel');
    const calDays = document.getElementById('calDays');
    const calPrev = document.getElementById('calPrev');
    const calNext = document.getElementById('calNext');
    const calTimes = document.getElementById('calTimes');
    const calSelectedDateLabel = document.getElementById('calSelectedDateLabel');
    const calSlots = document.querySelectorAll('.cal-slot');
    const calSummary = document.getElementById('calSummary');
    const calSummaryText = document.getElementById('calSummaryText');
    const calClear = document.getElementById('calClear');
    const bookingSlotInput = document.getElementById('bookingSlot');
    const selectedSlotBanner = document.getElementById('selectedSlotBanner');
    const selectedSlotText = document.getElementById('selectedSlotText');

    const monthNames = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];
    const weekdayShort = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    let viewYear = today.getFullYear();
    let viewMonth = today.getMonth();
    let selectedDate = null;
    let selectedTime = '';

    const formatDatePretty = (d) =>
        `${weekdayShort[d.getDay()]}, ${monthNames[d.getMonth()].slice(0, 3)} ${d.getDate()}, ${d.getFullYear()}`;

    const syncBookingSelection = () => {
        const hasFullSlot = Boolean(selectedDate && selectedTime);
        if (hasFullSlot) {
            const label = `${formatDatePretty(selectedDate)} at ${selectedTime} WAT`;
            if (bookingSlotInput) bookingSlotInput.value = label;
            if (calSummaryText) calSummaryText.textContent = `Booked request: ${label}`;
            if (calSummary) calSummary.hidden = false;
            if (selectedSlotText) selectedSlotText.textContent = label;
            if (selectedSlotBanner) selectedSlotBanner.hidden = false;
        } else {
            if (bookingSlotInput) bookingSlotInput.value = '';
            if (calSummary) calSummary.hidden = true;
            if (selectedSlotBanner) selectedSlotBanner.hidden = true;
        }
    };

    const renderCalendar = () => {
        if (!calDays || !calMonthLabel) return;
        calMonthLabel.textContent = `${monthNames[viewMonth]} ${viewYear}`;
        calDays.innerHTML = '';

        // Disable navigating before current month
        const isCurrentMonth = viewYear === today.getFullYear() && viewMonth === today.getMonth();
        if (calPrev) calPrev.disabled = isCurrentMonth;

        // Limit look-ahead to 6 months
        const monthsAhead = (viewYear - today.getFullYear()) * 12 + (viewMonth - today.getMonth());
        if (calNext) calNext.disabled = monthsAhead >= 6;

        // Convert Sunday=0..Saturday=6 into Monday-first index (0..6)
        const firstDay = new Date(viewYear, viewMonth, 1).getDay();
        const mondayOffset = (firstDay + 6) % 7;
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

        for (let i = 0; i < mondayOffset; i++) {
            const spacer = document.createElement('span');
            spacer.className = 'cal-day-spacer';
            spacer.setAttribute('aria-hidden', 'true');
            calDays.appendChild(spacer);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const cellDate = new Date(viewYear, viewMonth, day);
            cellDate.setHours(0, 0, 0, 0);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cal-day';
            btn.textContent = String(day);
            btn.setAttribute('aria-label', formatDatePretty(cellDate));

            const isPast = cellDate < today;
            const isSunday = cellDate.getDay() === 0;
            const isToday = cellDate.getTime() === today.getTime();
            const isSelected = selectedDate && cellDate.getTime() === selectedDate.getTime();

            if (isToday) btn.classList.add('is-today');
            if (isSelected) btn.classList.add('is-selected');
            if (isPast || isSunday) btn.disabled = true;

            btn.addEventListener('click', () => {
                selectedDate = cellDate;
                selectedTime = '';
                calSlots.forEach((s) => s.classList.remove('is-selected'));
                if (calSelectedDateLabel) {
                    calSelectedDateLabel.textContent = formatDatePretty(cellDate);
                }
                if (calTimes) calTimes.hidden = false;
                syncBookingSelection();
                renderCalendar();
            });

            calDays.appendChild(btn);
        }
    };

    if (calPrev) {
        calPrev.addEventListener('click', () => {
            viewMonth -= 1;
            if (viewMonth < 0) {
                viewMonth = 11;
                viewYear -= 1;
            }
            renderCalendar();
        });
    }

    if (calNext) {
        calNext.addEventListener('click', () => {
            viewMonth += 1;
            if (viewMonth > 11) {
                viewMonth = 0;
                viewYear += 1;
            }
            renderCalendar();
        });
    }

    calSlots.forEach((slotBtn) => {
        slotBtn.addEventListener('click', () => {
            calSlots.forEach((s) => s.classList.remove('is-selected'));
            slotBtn.classList.add('is-selected');
            selectedTime = slotBtn.dataset.time || '';
            syncBookingSelection();
        });
    });

    if (calClear) {
        calClear.addEventListener('click', () => {
            selectedDate = null;
            selectedTime = '';
            calSlots.forEach((s) => s.classList.remove('is-selected'));
            if (calTimes) calTimes.hidden = true;
            syncBookingSelection();
            renderCalendar();
        });
    }

    renderCalendar();

    // 6. Contact Form AJAX Submission
    const form = document.getElementById('contact-form');
    const feedback = document.getElementById('formFeedback');

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            const originalHTML = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<span>Sending Request...</span>';
            if (feedback) {
                feedback.textContent = '';
                feedback.className = 'form-feedback';
            }

            try {
                const formData = new FormData(form);
                const slot = formData.get('booking_slot');
                if (slot) {
                    const currentMessage = String(formData.get('message') || '').trim();
                    formData.set('message', `[Preferred Consultation Slot: ${slot}]\n\n${currentMessage}`);
                }

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (data.status === 'success') {
                    btn.innerHTML = '<span>Request Sent</span>';
                    if (feedback) {
                        feedback.textContent = data.message || 'Thank you — I will respond shortly.';
                        feedback.classList.add('is-success');
                    }
                    form.reset();
                    selectedDate = null;
                    selectedTime = '';
                    calSlots.forEach((s) => s.classList.remove('is-selected'));
                    if (calTimes) calTimes.hidden = true;
                    syncBookingSelection();
                    renderCalendar();
                } else {
                    btn.innerHTML = '<span>Please Try Again</span>';
                    if (feedback) {
                        feedback.textContent = data.message || 'Submission failed. Please check your details.';
                        feedback.classList.add('is-error');
                    }
                }
            } catch {
                btn.innerHTML = '<span>Connection Error</span>';
                if (feedback) {
                    feedback.textContent = 'Unable to send right now. Please email eghedestiny10@gmail.com directly.';
                    feedback.classList.add('is-error');
                }
            } finally {
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.disabled = false;
                }, 3200);
            }
        });
    }
});
