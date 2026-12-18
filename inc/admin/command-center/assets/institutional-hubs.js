(function () {
    'use strict';

    let sanctionedState = null;
    let instState = null;
    let sanctionedLoading = false;
    let instLoading = false;
    let activeSanctionedTab = 'seats';
    const urlParams = new URLSearchParams(window.location.search || '');
    const initialInstTab = urlParams.get('inst_tab');
    let activeInstTab = ['enrollment', 'prospectus', 'holidays', 'library', 'vksu', 'campus'].includes(initialInstTab) ? initialInstTab : 'enrollment';
    let activeCampusListKey = 'ec_facilities';

    function esc(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function api(path, options) {
        if (window.wp && wp.apiFetch) {
            return wp.apiFetch(Object.assign({ path: '/mvc/v1' + path }, options || {}));
        }
        const root = (window.MVC_DATA && window.MVC_DATA.root) || '/wp-json/';
        const nonce = (window.MVC_DATA && window.MVC_DATA.nonce) || '';
        return fetch(root.replace(/\/$/, '') + '/mvc/v1' + path, Object.assign({
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': nonce
            }
        }, options || {})).then(r => r.json());
    }

    function toast(msg, isError) {
        let host = document.getElementById('mvcToastContainer');
        if (!host) {
            host = document.createElement('div');
            host.id = 'mvcToastContainer';
            host.style.cssText = 'position:fixed; right:24px; bottom:24px; z-index:99999; max-width:380px;';
            document.body.appendChild(host);
        }
        const item = document.createElement('div');
        item.className = 'mvc-toast ' + (isError ? 'mvc-toast-danger' : 'mvc-toast-success');
        item.style.cssText = 'padding:12px 16px; border-radius:8px; margin-top:8px; font-weight:600; font-size:13px; color:#fff; box-shadow:0 6px 20px rgba(0,0,0,0.15); background:' + (isError ? '#B91C1C' : '#047857') + ';';
        item.textContent = msg;
        host.appendChild(item);
        setTimeout(() => item.remove(), 4000);
    }

    function openMediaPicker(title, type, onSelect) {
        if (!window.wp || !wp.media) {
            toast('WordPress Media Library is not available on this screen.', true);
            return;
        }
        const frame = wp.media({
            title: title || 'Select File',
            library: type ? { type: type } : {},
            button: { text: 'Use Selected File' },
            multiple: false
        });
        frame.on('select', function () {
            const att = frame.state().get('selection').first().toJSON();
            if (att && att.url) onSelect(att.url);
        });
        frame.open();
    }

    function moveRow(arr, idx, dir) {
        const next = idx + dir;
        if (next < 0 || next >= arr.length) return;
        const tmp = arr[idx];
        arr[idx] = arr[next];
        arr[next] = tmp;
        arr.forEach((row, i) => { row.display_order = i + 1; });
    }

    /* =====================================================================
       1. CENTRAL 3-TAB SANCTIONED SEATS & POSTS HUB
       ===================================================================== */
    window.mvcLoadSanctionedHub = async function () {
        const root = document.getElementById('mvcSanctionedHubBody');
        if (!root || sanctionedLoading) return;
        sanctionedLoading = true;
        if (!sanctionedState) {
            root.innerHTML = '<div style="padding:40px; text-align:center; color:#64748B;">Loading Sanctioned Seats &amp; Strength Rosters...</div>';
        }
        try {
            const res = await api('/sanctioned-hub');
            if (!res || !Array.isArray(res.ug_rows)) {
                throw new Error((res && res.message) ? res.message : 'Unexpected server response');
            }
            sanctionedState = res;
            renderSanctionedHub();
        } catch (err) {
            root.innerHTML = '<div style="padding:24px; background:#FEF2F2; border:1px solid #FECACA; border-radius:8px; color:#B91C1C; font-weight:600;">Failed to load Sanctioned Hub: ' + esc(err && err.message ? err.message : 'Error') + '</div>';
        } finally {
            sanctionedLoading = false;
        }
    };

    function renderDeptOptions(selectedSlug) {
        const depts = (sanctionedState && sanctionedState.departments) || [];
        let opts = '<option value="">— Unlinked / General —</option>';
        depts.forEach(d => {
            const sel = (selectedSlug === d.slug) ? ' selected' : '';
            opts += '<option value="' + esc(d.slug) + '"' + sel + '>' + esc(d.title) + ' (' + esc(d.slug) + ')</option>';
        });
        return opts;
    }

    function renderSanctionedHub() {
        const root = document.getElementById('mvcSanctionedHubBody');
        if (!root || !sanctionedState) return;

        // Tab buttons active styling
        document.querySelectorAll('#mvcSanctionedHubTabs [data-sh-tab]').forEach(btn => {
            const active = btn.getAttribute('data-sh-tab') === activeSanctionedTab;
            btn.className = active ? 'mvc-btn mvc-btn-primary' : 'mvc-btn mvc-btn-outline';
            btn.onclick = () => {
                activeSanctionedTab = btn.getAttribute('data-sh-tab');
                renderSanctionedHub();
            };
        });

        if (activeSanctionedTab === 'seats') {
            const ug = sanctionedState.ug_rows || [];
            const pg = sanctionedState.pg_rows || [];
            const ugTotal = ug.reduce((a, r) => a + (parseInt(r.seats, 10) || 0), 0);
            const pgTotal = pg.reduce((a, r) => a + (parseInt(r.seats, 10) || 0), 0);

            root.innerHTML = `
                <div class="mvc-metric-grid" style="margin-bottom:20px;">
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">UG Sanctioned Intake</span><span>🎓</span></div><div class="mvc-metric-val">${ugTotal.toLocaleString()}</div><div class="mvc-metric-foot"><span class="mvc-foot-pill">${ug.length} UG Rows</span></div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">PG &amp; Vocational Intake</span><span>🏛️</span></div><div class="mvc-metric-val">${pgTotal.toLocaleString()}</div><div class="mvc-metric-foot"><span class="mvc-foot-pill">${pg.length} PG / Voc Rows</span></div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Total College Intake</span><span>📊</span></div><div class="mvc-metric-val">${(ugTotal + pgTotal).toLocaleString()}</div><div class="mvc-metric-foot"><a href="${esc(sanctionedState.urls.seats)}" target="_blank" class="mvc-metric-link">View /sanctioned-seat/ &rarr;</a></div></div>
                </div>

                <div class="mvc-card" style="padding:20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div>
                            <h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">1A. Undergraduate (UG) Sanctioned Intake Seats</h3>
                            <div style="font-size:12px; color:var(--mvc-text-muted);">Saving automatically updates both /sanctioned-seat/ and each linked Department post's <code>sanctioned_seats</code> field.</div>
                        </div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddUgSeatBtn">+ Add UG Row</button>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="mvc-table" style="width:100%;">
                            <thead><tr><th style="width:72px;">Order</th><th>Stream</th><th>Display Dept Name</th><th>Linked Dept CPT</th><th style="width:95px;">Seats</th><th>Affiliating Body</th><th style="width:130px;">Actions</th></tr></thead>
                            <tbody id="mvcUgSeatsBody"></tbody>
                        </table>
                    </div>
                </div>

                <div class="mvc-card" style="padding:20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div>
                            <h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">1B. Postgraduate (PG) &amp; Vocational Intake Seats</h3>
                            <div style="font-size:12px; color:var(--mvc-text-muted);">Supports M.A. centers and self-financed BCA / BBA programs synced to their departments.</div>
                        </div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddPgSeatBtn">+ Add PG / Vocational Row</button>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="mvc-table" style="width:100%;">
                            <thead><tr><th style="width:72px;">Order</th><th>Program / Level</th><th>Display Dept Name</th><th>Linked Dept CPT</th><th style="width:95px;">Seats</th><th>Affiliation</th><th style="width:130px;">Actions</th></tr></thead>
                            <tbody id="mvcPgSeatsBody"></tbody>
                        </table>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:12px;">
                    <button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveSeatsBtn" style="padding:10px 22px; font-weight:700;">💾 Save Seats &amp; Sync All Departments</button>
                </div>
            `;

            const ugBody = document.getElementById('mvcUgSeatsBody');
            ug.forEach((r, i) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><input type="number" min="1" class="mvc-input" style="padding:5px 7px;" data-ug="display_order" data-i="${i}" value="${esc(r.display_order || (i + 1))}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 7px;" data-ug="stream" data-i="${i}" value="${esc(r.stream)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 7px;" data-ug="dept" data-i="${i}" value="${esc(r.dept)}"></td>
                    <td><select class="mvc-input" style="padding:5px 7px;" data-ug="dept_slug" data-i="${i}">${renderDeptOptions(r.dept_slug)}</select></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 7px;" data-ug="seats" data-i="${i}" value="${esc(r.seats)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 7px;" data-ug="body" data-i="${i}" value="${esc(r.body)}"></td>
                    <td>
                        <div style="display:flex; gap:4px;">
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-ug="${i}:-1">↑</button>
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-ug="${i}:1">↓</button>
                            <button type="button" class="mvc-btn mvc-btn-danger" style="padding:4px 7px;" data-rm-ug="${i}">✕</button>
                        </div>
                    </td>
                `;
                ugBody.appendChild(tr);
            });

            const pgBody = document.getElementById('mvcPgSeatsBody');
            pg.forEach((r, i) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><input type="number" min="1" class="mvc-input" style="padding:5px 7px;" data-pg="display_order" data-i="${i}" value="${esc(r.display_order || (i + 1))}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 7px;" data-pg="program" data-i="${i}" value="${esc(r.program)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 7px;" data-pg="dept" data-i="${i}" value="${esc(r.dept)}"></td>
                    <td><select class="mvc-input" style="padding:5px 7px;" data-pg="dept_slug" data-i="${i}">${renderDeptOptions(r.dept_slug)}</select></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 7px;" data-pg="seats" data-i="${i}" value="${esc(r.seats)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 7px;" data-pg="body" data-i="${i}" value="${esc(r.body)}"></td>
                    <td>
                        <div style="display:flex; gap:4px;">
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-pg="${i}:-1">↑</button>
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-pg="${i}:1">↓</button>
                            <button type="button" class="mvc-btn mvc-btn-danger" style="padding:4px 7px;" data-rm-pg="${i}">✕</button>
                        </div>
                    </td>
                `;
                pgBody.appendChild(tr);
            });

            root.querySelectorAll('[data-ug]').forEach(el => {
                const evt = el.tagName === 'SELECT' ? 'change' : 'input';
                el.addEventListener(evt, () => {
                    const idx = parseInt(el.getAttribute('data-i'), 10);
                    const k = el.getAttribute('data-ug');
                    sanctionedState.ug_rows[idx][k] = (k === 'seats' || k === 'display_order') ? (parseInt(el.value, 10) || 0) : el.value;
                });
            });
            root.querySelectorAll('[data-pg]').forEach(el => {
                const evt = el.tagName === 'SELECT' ? 'change' : 'input';
                el.addEventListener(evt, () => {
                    const idx = parseInt(el.getAttribute('data-i'), 10);
                    const k = el.getAttribute('data-pg');
                    sanctionedState.pg_rows[idx][k] = (k === 'seats' || k === 'display_order') ? (parseInt(el.value, 10) || 0) : el.value;
                });
            });
            root.querySelectorAll('[data-mv-ug]').forEach(btn => {
                btn.onclick = () => {
                    const [i, d] = btn.getAttribute('data-mv-ug').split(':').map(Number);
                    moveRow(sanctionedState.ug_rows, i, d);
                    renderSanctionedHub();
                };
            });
            root.querySelectorAll('[data-mv-pg]').forEach(btn => {
                btn.onclick = () => {
                    const [i, d] = btn.getAttribute('data-mv-pg').split(':').map(Number);
                    moveRow(sanctionedState.pg_rows, i, d);
                    renderSanctionedHub();
                };
            });
            root.querySelectorAll('[data-rm-ug]').forEach(btn => {
                btn.onclick = () => {
                    sanctionedState.ug_rows.splice(parseInt(btn.getAttribute('data-rm-ug'), 10), 1);
                    renderSanctionedHub();
                };
            });
            root.querySelectorAll('[data-rm-pg]').forEach(btn => {
                btn.onclick = () => {
                    sanctionedState.pg_rows.splice(parseInt(btn.getAttribute('data-rm-pg'), 10), 1);
                    renderSanctionedHub();
                };
            });
            document.getElementById('mvcAddUgSeatBtn').onclick = () => {
                sanctionedState.ug_rows.push({ stream: 'Science', dept: '', dept_slug: '', seats: 60, body: 'Veer Kunwar Singh University, Ara', display_order: sanctionedState.ug_rows.length + 1 });
                renderSanctionedHub();
            };
            document.getElementById('mvcAddPgSeatBtn').onclick = () => {
                sanctionedState.pg_rows.push({ program: 'Master of Arts (M.A.)', dept: '', dept_slug: '', seats: 60, body: 'VKSU Ara / Govt. of Bihar', display_order: sanctionedState.pg_rows.length + 1 });
                renderSanctionedHub();
            };
            document.getElementById('mvcSaveSeatsBtn').onclick = async function () {
                this.disabled = true;
                try {
                    const res = await api('/sanctioned-hub', {
                        method: 'POST',
                        data: { tab: 'seats', ug_rows: sanctionedState.ug_rows, pg_rows: sanctionedState.pg_rows }
                    });
                    if (res && res.data) sanctionedState = res.data;
                    toast(res.message || 'Department seats saved & synced.');
                    renderSanctionedHub();
                } catch (err) {
                    toast(err.message || 'Save failed.', true);
                } finally {
                    this.disabled = false;
                }
            };
        } else if (activeSanctionedTab === 'teachers') {
            const rows = sanctionedState.teacher_rows || [];
            const totSan = rows.reduce((a, r) => a + (parseInt(r.sanctioned, 10) || 0), 0);
            const totWork = rows.reduce((a, r) => a + (parseInt(r.working, 10) || 0), 0);
            const totGuest = rows.reduce((a, r) => a + (parseInt(r.guest, 10) || 0), 0);
            const totVac = rows.reduce((a, r) => a + Math.max(0, (parseInt(r.sanctioned, 10) || 0) - (parseInt(r.working, 10) || 0)), 0);

            root.innerHTML = `
                <div class="mvc-metric-grid" style="margin-bottom:20px;">
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Sanctioned Govt. Posts</span><span>📜</span></div><div class="mvc-metric-val">${totSan}</div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Working Regular</span><span>✅</span></div><div class="mvc-metric-val">${totWork}</div><div class="mvc-metric-foot"><span class="mvc-foot-pill">Live Faculty CPT: ${sanctionedState.live_faculty_total || 0}</span></div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Guest / Ad-hoc</span><span>🎓</span></div><div class="mvc-metric-val">${totGuest}</div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Net Vacancies</span><span>⚠️</span></div><div class="mvc-metric-val">${totVac}</div><div class="mvc-metric-foot"><a href="${esc(sanctionedState.urls.teachers)}" target="_blank" class="mvc-metric-link">View /sanctioned-teachers/ &rarr;</a></div></div>
                </div>

                <div class="mvc-card" style="padding:20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div>
                            <h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">2. Sanctioned Faculty Posts &amp; Strength</h3>
                            <div style="font-size:12px; color:var(--mvc-text-muted);">Live published Faculty CPT counts per department are shown for verification alongside sanctioned numbers.</div>
                        </div>
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <button type="button" class="mvc-btn mvc-btn-outline" id="mvcSyncTeacherLiveBtn">🔄 Fill Working from Live CPT Counts</button>
                            <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddTeacherRowBtn">+ Add Department Row</button>
                        </div>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="mvc-table" style="width:100%;">
                            <thead><tr><th style="width:65px;">Order</th><th>Department</th><th>Hindi Name</th><th>Group</th><th>Dept Slug</th><th style="width:76px;">Sanctioned</th><th style="width:70px;">Live CPT</th><th style="width:76px;">Working</th><th style="width:70px;">Guest</th><th>Note</th><th style="width:120px;">Actions</th></tr></thead>
                            <tbody id="mvcTeachersBody"></tbody>
                        </table>
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end;">
                    <button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveTeachersBtn" style="padding:10px 22px; font-weight:700;">💾 Save Sanctioned Faculty Roster</button>
                </div>
            `;

            const tBody = document.getElementById('mvcTeachersBody');
            rows.forEach((r, i) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><input type="number" min="1" class="mvc-input" style="padding:5px 6px;" data-tr="display_order" data-i="${i}" value="${esc(r.display_order || (i + 1))}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-tr="dept" data-i="${i}" value="${esc(r.dept)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-tr="hindi" data-i="${i}" value="${esc(r.hindi)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-tr="faculty_group" data-i="${i}" value="${esc(r.faculty_group)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-tr="dept_slug" data-i="${i}" value="${esc(r.dept_slug)}"></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 6px;" data-tr="sanctioned" data-i="${i}" value="${esc(r.sanctioned)}"></td>
                    <td style="text-align:center;"><span class="mvc-badge mvc-badge-publish">${parseInt(r.live_faculty_count || 0, 10)}</span></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 6px;" data-tr="working" data-i="${i}" value="${esc(r.working)}"></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 6px;" data-tr="guest" data-i="${i}" value="${esc(r.guest)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-tr="note" data-i="${i}" value="${esc(r.note)}"></td>
                    <td>
                        <div style="display:flex; gap:4px;">
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-tr="${i}:-1">↑</button>
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-tr="${i}:1">↓</button>
                            <button type="button" class="mvc-btn mvc-btn-danger" style="padding:4px 7px;" data-rm-tr="${i}">✕</button>
                        </div>
                    </td>
                `;
                tBody.appendChild(tr);
            });

            root.querySelectorAll('[data-tr]').forEach(el => {
                el.addEventListener('input', () => {
                    const idx = parseInt(el.getAttribute('data-i'), 10);
                    const k = el.getAttribute('data-tr');
                    sanctionedState.teacher_rows[idx][k] = ['sanctioned', 'working', 'guest', 'display_order'].includes(k) ? (parseInt(el.value, 10) || 0) : el.value;
                });
            });
            root.querySelectorAll('[data-mv-tr]').forEach(btn => {
                btn.onclick = () => {
                    const [i, d] = btn.getAttribute('data-mv-tr').split(':').map(Number);
                    moveRow(sanctionedState.teacher_rows, i, d);
                    renderSanctionedHub();
                };
            });
            root.querySelectorAll('[data-rm-tr]').forEach(btn => {
                btn.onclick = () => {
                    sanctionedState.teacher_rows.splice(parseInt(btn.getAttribute('data-rm-tr'), 10), 1);
                    renderSanctionedHub();
                };
            });
            document.getElementById('mvcSyncTeacherLiveBtn').onclick = () => {
                sanctionedState.teacher_rows.forEach(r => {
                    if (typeof r.live_faculty_count === 'number' && r.dept_slug !== 'principal-desk') {
                        r.working = r.live_faculty_count;
                    }
                });
                toast('Working counts populated from published Faculty directory. Review and click Save.');
                renderSanctionedHub();
            };
            document.getElementById('mvcAddTeacherRowBtn').onclick = () => {
                sanctionedState.teacher_rows.push({ dept: '', hindi: '', faculty_group: 'Natural Sciences', dept_slug: '', sanctioned: 0, working: 0, guest: 0, note: '', display_order: sanctionedState.teacher_rows.length + 1, live_faculty_count: 0 });
                renderSanctionedHub();
            };
            document.getElementById('mvcSaveTeachersBtn').onclick = async function () {
                this.disabled = true;
                try {
                    const res = await api('/sanctioned-hub', { method: 'POST', data: { tab: 'teachers', rows: sanctionedState.teacher_rows } });
                    if (res && res.data) sanctionedState = res.data;
                    toast(res.message || 'Sanctioned faculty saved.');
                    renderSanctionedHub();
                } catch (err) {
                    toast(err.message || 'Save failed.', true);
                } finally {
                    this.disabled = false;
                }
            };
        } else {
            const rows = sanctionedState.non_teacher_rows || [];
            const liveStaff = sanctionedState.live_staff_summary || { total: 0, permanent: 0, contractual: 0 };
            const totSan = rows.reduce((a, r) => a + (parseInt(r.sanctioned, 10) || 0), 0);
            const totWork = rows.reduce((a, r) => a + (parseInt(r.working, 10) || 0), 0);
            const totCont = rows.reduce((a, r) => a + (parseInt(r.contractual, 10) || 0), 0);
            const totVac = rows.reduce((a, r) => a + Math.max(0, (parseInt(r.sanctioned, 10) || 0) - (parseInt(r.working, 10) || 0)), 0);

            root.innerHTML = `
                <div class="mvc-metric-grid" style="margin-bottom:20px;">
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Sanctioned Staff Posts</span><span>🏛️</span></div><div class="mvc-metric-val">${totSan}</div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Working Permanent</span><span>✅</span></div><div class="mvc-metric-val">${totWork}</div><div class="mvc-metric-foot"><span class="mvc-foot-pill">Live Directory Permanent: ${liveStaff.permanent}</span></div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Contractual / Outsourced</span><span>🤝</span></div><div class="mvc-metric-val">${totCont}</div><div class="mvc-metric-foot"><span class="mvc-foot-pill">Live Directory Contractual: ${liveStaff.contractual}</span></div></div>
                    <div class="mvc-metric-card"><div class="mvc-metric-top"><span class="mvc-metric-label">Net Vacancies</span><span>⚠️</span></div><div class="mvc-metric-val">${totVac}</div><div class="mvc-metric-foot"><a href="${esc(sanctionedState.urls.non_teachers)}" target="_blank" class="mvc-metric-link">View /sanctioned-non-teachers/ &rarr;</a></div></div>
                </div>

                <div class="mvc-card" style="padding:20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div>
                            <h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">3. Sanctioned Non-Teaching Cadre Matrix</h3>
                            <div style="font-size:12px; color:var(--mvc-text-muted);">Live Non-Teaching Staff Directory currently has ${liveStaff.total} published staff records (${liveStaff.permanent} Permanent, ${liveStaff.contractual} Contractual).</div>
                        </div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddNtRowBtn">+ Add Cadre Row</button>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="mvc-table" style="width:100%;">
                            <thead><tr><th style="width:65px;">Order</th><th>Designation</th><th>Hindi Name</th><th>Cadre</th><th>Pay Level</th><th style="width:76px;">Sanctioned</th><th style="width:76px;">Working</th><th style="width:82px;">Contractual</th><th>Note</th><th style="width:120px;">Actions</th></tr></thead>
                            <tbody id="mvcNtBody"></tbody>
                        </table>
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end;">
                    <button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveNtBtn" style="padding:10px 22px; font-weight:700;">💾 Save Sanctioned Non-Teaching Roster</button>
                </div>
            `;

            const ntBody = document.getElementById('mvcNtBody');
            rows.forEach((r, i) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><input type="number" min="1" class="mvc-input" style="padding:5px 6px;" data-nt="display_order" data-i="${i}" value="${esc(r.display_order || (i + 1))}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-nt="designation" data-i="${i}" value="${esc(r.designation)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-nt="hindi" data-i="${i}" value="${esc(r.hindi)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-nt="cadre" data-i="${i}" value="${esc(r.cadre)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-nt="pay_level" data-i="${i}" value="${esc(r.pay_level)}"></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 6px;" data-nt="sanctioned" data-i="${i}" value="${esc(r.sanctioned)}"></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 6px;" data-nt="working" data-i="${i}" value="${esc(r.working)}"></td>
                    <td><input type="number" min="0" class="mvc-input" style="padding:5px 6px;" data-nt="contractual" data-i="${i}" value="${esc(r.contractual)}"></td>
                    <td><input type="text" class="mvc-input" style="padding:5px 6px;" data-nt="note" data-i="${i}" value="${esc(r.note)}"></td>
                    <td>
                        <div style="display:flex; gap:4px;">
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-nt="${i}:-1">↑</button>
                            <button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv-nt="${i}:1">↓</button>
                            <button type="button" class="mvc-btn mvc-btn-danger" style="padding:4px 7px;" data-rm-nt="${i}">✕</button>
                        </div>
                    </td>
                `;
                ntBody.appendChild(tr);
            });

            root.querySelectorAll('[data-nt]').forEach(el => {
                el.addEventListener('input', () => {
                    const idx = parseInt(el.getAttribute('data-i'), 10);
                    const k = el.getAttribute('data-nt');
                    sanctionedState.non_teacher_rows[idx][k] = ['sanctioned', 'working', 'contractual', 'display_order'].includes(k) ? (parseInt(el.value, 10) || 0) : el.value;
                });
            });
            root.querySelectorAll('[data-mv-nt]').forEach(btn => {
                btn.onclick = () => {
                    const [i, d] = btn.getAttribute('data-mv-nt').split(':').map(Number);
                    moveRow(sanctionedState.non_teacher_rows, i, d);
                    renderSanctionedHub();
                };
            });
            root.querySelectorAll('[data-rm-nt]').forEach(btn => {
                btn.onclick = () => {
                    sanctionedState.non_teacher_rows.splice(parseInt(btn.getAttribute('data-rm-nt'), 10), 1);
                    renderSanctionedHub();
                };
            });
            document.getElementById('mvcAddNtRowBtn').onclick = () => {
                sanctionedState.non_teacher_rows.push({ designation: '', hindi: '', cadre: 'Ministerial & Clerical', pay_level: '', sanctioned: 0, working: 0, contractual: 0, note: '', display_order: sanctionedState.non_teacher_rows.length + 1 });
                renderSanctionedHub();
            };
            document.getElementById('mvcSaveNtBtn').onclick = async function () {
                this.disabled = true;
                try {
                    const res = await api('/sanctioned-hub', { method: 'POST', data: { tab: 'non_teachers', rows: sanctionedState.non_teacher_rows } });
                    if (res && res.data) sanctionedState = res.data;
                    toast(res.message || 'Sanctioned non-teaching roster saved.');
                    renderSanctionedHub();
                } catch (err) {
                    toast(err.message || 'Save failed.', true);
                } finally {
                    this.disabled = false;
                }
            };
        }
    }

    /* =====================================================================
       2. PAGES & CAMPUS DATA CONFIGURATION HUB
       ===================================================================== */
    window.mvcLoadInstitutionalData = async function () {
        const root = document.getElementById('mvcInstitutionalDataBody');
        if (!root || instLoading) return;
        instLoading = true;
        if (!instState) {
            root.innerHTML = '<div style="padding:40px; text-align:center; color:#64748B;">Loading Campus &amp; Page Configurations...</div>';
        }
        try {
            const res = await api('/institutional-data');
            if (!res || !res.enrollment) {
                throw new Error((res && res.message) ? res.message : 'Unexpected server response');
            }
            instState = res;
            renderInstitutionalDataHub();
        } catch (err) {
            root.innerHTML = '<div style="padding:24px; background:#FEF2F2; border:1px solid #FECACA; border-radius:8px; color:#B91C1C; font-weight:600;">Failed to load configuration hub: ' + esc(err && err.message ? err.message : 'Error') + '</div>';
        } finally {
            instLoading = false;
        }
    };

    function bindGenericTable(tbodyId, rows, cols, onMediaPick, opts) {
        const tbody = document.getElementById(tbodyId);
        if (!tbody) return;
        const cfg = opts || {};
        tbody.innerHTML = '';
        rows.forEach((row, i) => {
            const tr = document.createElement('tr');
            let cells = cfg.showIndex ? '<td style="font-weight:700; color:var(--mvc-navy); text-align:center;">' + (i + 1) + '</td>' : '';
            cols.forEach(c => {
                const val = row[c.key] !== undefined && row[c.key] !== null ? row[c.key] : '';
                if (c.type === 'checkbox') {
                    cells += '<td style="text-align:center;"><input type="checkbox" data-col="' + esc(c.key) + '" data-i="' + i + '"' + (val ? ' checked' : '') + '></td>';
                } else if (c.type === 'media') {
                    cells += '<td><div style="display:flex; gap:4px;"><input type="text" class="mvc-input" style="padding:5px 7px;" data-col="' + esc(c.key) + '" data-i="' + i + '" value="' + esc(val) + '"><button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 8px;" data-pick="' + esc(c.key) + ':' + i + '">📁</button></div></td>';
                } else {
                    const extra = c.type === 'number' && c.min !== undefined ? ' min="' + c.min + '"' : '';
                    cells += '<td><input type="' + (c.type || 'text') + '" class="mvc-input" style="padding:5px 7px;" data-col="' + esc(c.key) + '" data-i="' + i + '" value="' + esc(val) + '"' + extra + '></td>';
                }
            });
            cells += '<td><div style="display:flex; gap:4px;"><button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv="' + i + ':-1">↑</button><button type="button" class="mvc-btn mvc-btn-outline" style="padding:4px 7px;" data-mv="' + i + ':1">↓</button><button type="button" class="mvc-btn mvc-btn-danger" style="padding:4px 7px;" data-rm="' + i + '">✕</button></div></td>';
            tr.innerHTML = cells;
            tbody.appendChild(tr);
        });

        tbody.querySelectorAll('[data-col]').forEach(el => {
            const evt = el.type === 'checkbox' ? 'change' : 'input';
            el.addEventListener(evt, () => {
                const idx = parseInt(el.getAttribute('data-i'), 10);
                const k = el.getAttribute('data-col');
                rows[idx][k] = el.type === 'checkbox' ? el.checked : (el.type === 'number' ? (parseInt(el.value, 10) || 0) : el.value);
                if (typeof cfg.onChange === 'function') cfg.onChange(rows);
            });
        });
        tbody.querySelectorAll('[data-pick]').forEach(btn => {
            btn.onclick = () => {
                const parts = btn.getAttribute('data-pick').split(':');
                const k = parts[0], idx = parseInt(parts[1], 10);
                openMediaPicker('Select Asset', '', url => {
                    rows[idx][k] = url;
                    if (typeof onMediaPick === 'function') onMediaPick();
                });
            };
        });
        tbody.querySelectorAll('[data-mv]').forEach(btn => {
            btn.onclick = () => {
                const [i, d] = btn.getAttribute('data-mv').split(':').map(Number);
                moveRow(rows, i, d);
                if (typeof onMediaPick === 'function') onMediaPick();
            };
        });
        tbody.querySelectorAll('[data-rm]').forEach(btn => {
            btn.onclick = () => {
                rows.splice(parseInt(btn.getAttribute('data-rm'), 10), 1);
                if (typeof onMediaPick === 'function') onMediaPick();
            };
        });
    }

    async function saveInstSection(btnEl, payload) {
        btnEl.disabled = true;
        try {
            const res = await api('/institutional-data', { method: 'POST', data: payload });
            if (res && res.data) instState = res.data;
            toast(res.message || 'Configuration saved.');
            renderInstitutionalDataHub();
        } catch (err) {
            toast(err.message || 'Save failed.', true);
        } finally {
            btnEl.disabled = false;
        }
    }

    function renderInstitutionalDataHub() {
        const root = document.getElementById('mvcInstitutionalDataBody');
        if (!root || !instState) return;

        document.querySelectorAll('#mvcInstDataTabs [data-inst-tab]').forEach(btn => {
            const active = btn.getAttribute('data-inst-tab') === activeInstTab;
            btn.className = active ? 'mvc-btn mvc-btn-primary' : 'mvc-btn mvc-btn-outline';
            btn.onclick = () => {
                activeInstTab = btn.getAttribute('data-inst-tab');
                renderInstitutionalDataHub();
            };
        });

        if (activeInstTab === 'enrollment') {
            const rows = instState.enrollment.rows || [];
            root.innerHTML = `
                <div class="mvc-card" style="padding:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div><h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">Enrollment Position (/enrollment-position/)</h3><div style="font-size:12px; color:var(--mvc-text-muted);">Category &amp; gender distribution published on /enrollment-position/.</div></div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddEnrBtn">+ Add Session Row</button>
                    </div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr><th>Session</th><th>Program Level</th><th>Male</th><th>Female</th><th>Gen</th><th>BC-I</th><th>BC-II</th><th>SC</th><th>ST</th><th>Min.</th><th>Total</th><th>Actions</th></tr></thead><tbody id="mvcEnrBody"></tbody></table></div>
                    <div style="display:flex; justify-content:flex-end; margin-top:16px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveEnrBtn">💾 Save Enrollment Position</button></div>
                </div>
            `;
            bindGenericTable('mvcEnrBody', rows, [
                { key: 'session' }, { key: 'level' }, { key: 'male' }, { key: 'female' }, { key: 'gen' },
                { key: 'bc1' }, { key: 'bc2' }, { key: 'sc' }, { key: 'st' }, { key: 'minority' }, { key: 'total' }
            ], renderInstitutionalDataHub);
            document.getElementById('mvcAddEnrBtn').onclick = () => {
                rows.push({ session: '2025-2029', level: 'FYUGP Semester I-II', male: '0', female: '0', gen: '0', bc1: '0', bc2: '0', sc: '0', st: '0', minority: '0', total: '0' });
                renderInstitutionalDataHub();
            };
            document.getElementById('mvcSaveEnrBtn').onclick = function () { saveInstSection(this, { section: 'enrollment', rows: rows }); };
        } else if (activeInstTab === 'prospectus') {
            const p = instState.prospectus || {};
            root.innerHTML = `
                <div class="mvc-card" style="padding:24px; max-width:820px;">
                    <h3 style="margin:0 0 16px; font-size:16px; color:var(--mvc-navy);">College Prospectus (/college-prospectus/)</h3>
                    <div style="display:flex; flex-direction:column; gap:14px;">
                        <div><label style="font-weight:700; font-size:13px;">Prospectus Heading / Session Title</label><input type="text" id="mvcProTitle" class="mvc-input" value="${esc(p.title)}"></div>
                        <div><label style="font-weight:700; font-size:13px;">Description</label><textarea id="mvcProDesc" rows="3" class="mvc-input">${esc(p.desc)}</textarea></div>
                        <div>
                            <label style="font-weight:700; font-size:13px;">Prospectus PDF Document URL</label>
                            <div style="display:flex; gap:8px; margin-top:4px;">
                                <input type="url" id="mvcProPdf" class="mvc-input" value="${esc(p.pdf_url)}">
                                <button type="button" class="mvc-btn mvc-btn-outline" id="mvcPickProPdfBtn">📁 Media Library</button>
                            </div>
                        </div>
                        <div style="display:flex; justify-content:flex-end; margin-top:8px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveProBtn">💾 Save Prospectus</button></div>
                    </div>
                </div>
            `;
            document.getElementById('mvcPickProPdfBtn').onclick = () => openMediaPicker('Select College Prospectus PDF', 'application/pdf', url => {
                document.getElementById('mvcProPdf').value = url;
            });
            document.getElementById('mvcSaveProBtn').onclick = function () {
                saveInstSection(this, {
                    section: 'prospectus',
                    title: document.getElementById('mvcProTitle').value,
                    desc: document.getElementById('mvcProDesc').value,
                    pdf_url: document.getElementById('mvcProPdf').value
                });
            };
        } else if (activeInstTab === 'holidays') {
            const hols = instState.holidays.rows || [];
            const holMeta = instState.holidays.meta || {};
            const mat = instState.calendar_matrix.rows || [];
            const sumHolDays = () => hols.reduce((acc, r) => acc + Math.max(0, parseInt(r.days, 10) || 0), 0);
            root.innerHTML = `
                <div class="mvc-card" style="padding:20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div>
                            <h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">Holiday Calendar (/holiday-calendar/)</h3>
                            <div style="font-size:12px; color:var(--mvc-text-muted); margin-top:2px;">
                                Entries: <strong>${hols.length}</strong> &bull; Total Holiday Days (Incl. Sundays): <strong id="mvcHolDaysTotal">${sumHolDays()}</strong>
                            </div>
                        </div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddHolBtn">+ Add Holiday</button>
                    </div>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:14px; margin-bottom:16px;">
                        <div><label style="font-weight:700; font-size:12px;">Issuing Authority / Header</label><input type="text" id="mvcHolAuthority" class="mvc-input" value="${esc(holMeta.authority)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">Table Section Title</label><input type="text" id="mvcHolTitle" class="mvc-input" value="${esc(holMeta.title)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">Total Holidays (Excl. Sundays)</label><input type="number" min="0" id="mvcHolExclSun" class="mvc-input" value="${esc(holMeta.total_excl_sundays)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">Summer Vacation Days (Teachers)</label><input type="number" min="0" id="mvcHolSummerDays" class="mvc-input" value="${esc(holMeta.summer_vacation_days)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">Summer Vacation Period</label><input type="text" id="mvcHolSummerPeriod" class="mvc-input" value="${esc(holMeta.summer_vacation_period)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">Moon Sighting / Statutory Footnote</label><input type="text" id="mvcHolFootnote" class="mvc-input" value="${esc(holMeta.footnote)}"></div>
                        <div style="grid-column:1 / -1;"><label style="font-weight:700; font-size:12px;">Calendar Subtitle / Description</label><textarea id="mvcHolSubtitle" rows="2" class="mvc-input">${esc(holMeta.subtitle)}</textarea></div>
                    </div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr><th style="width:50px; text-align:center;">#</th><th>Occasion / Festival Name (पर्व / अवसर / अवकाश का नाम)</th><th style="width:90px;">Days (संख्या)</th><th>Date as per Calendar (तिथि)</th><th>Day(s) of Week (सप्ताह के दिन)</th><th style="width:115px;">Actions</th></tr></thead><tbody id="mvcHolBody"></tbody></table></div>
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:14px;">
                        <div style="font-size:12.5px; color:var(--mvc-text-muted);">Live Total (Incl. Sundays): <strong id="mvcHolDaysTotalFoot">${sumHolDays()} Days</strong> across ${hols.length} entries</div>
                        <button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveHolBtn">💾 Save Holiday Calendar</button>
                    </div>
                </div>
                <div class="mvc-card" style="padding:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div><h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">Academic Calendar Monthly Teaching Matrix (/academic-calendar/)</h3></div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddMatBtn">+ Add Month Row</button>
                    </div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr><th>Month</th><th style="width:80px;">Cal Days</th><th style="width:90px;">Holidays</th><th style="width:90px;">Teaching</th><th style="width:80px;">%</th><th>Primary Academic Activity</th><th>Actions</th></tr></thead><tbody id="mvcMatBody"></tbody></table></div>
                    <div style="display:flex; justify-content:flex-end; margin-top:14px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveMatBtn">💾 Save Monthly Matrix</button></div>
                </div>
            `;
            const updateHolTotalBadge = () => {
                const total = sumHolDays();
                const topEl = document.getElementById('mvcHolDaysTotal');
                const footEl = document.getElementById('mvcHolDaysTotalFoot');
                if (topEl) topEl.textContent = String(total);
                if (footEl) footEl.textContent = total + ' Days';
            };
            bindGenericTable('mvcHolBody', hols, [
                { key: 'occasion' },
                { key: 'days', type: 'number', min: 1 },
                { key: 'date' },
                { key: 'day_of_week' }
            ], renderInstitutionalDataHub, { showIndex: true, onChange: updateHolTotalBadge });
            bindGenericTable('mvcMatBody', mat, [
                { key: 'month' }, { key: 'cal_days', type: 'number' }, { key: 'sundays_holidays', type: 'number' },
                { key: 'teaching_days', type: 'number' }, { key: 'progress', type: 'number' }, { key: 'primary_activity' }
            ], renderInstitutionalDataHub);
            document.getElementById('mvcAddHolBtn').onclick = () => { hols.push({ occasion: '', days: 1, date: '', day_of_week: '' }); renderInstitutionalDataHub(); };
            document.getElementById('mvcAddMatBtn').onclick = () => { mat.push({ month: '', cal_days: 30, sundays_holidays: 6, teaching_days: 24, progress: 96, primary_activity: '' }); renderInstitutionalDataHub(); };
            document.getElementById('mvcSaveHolBtn').onclick = function () {
                saveInstSection(this, {
                    section: 'holidays',
                    rows: hols,
                    meta: {
                        authority: document.getElementById('mvcHolAuthority').value,
                        title: document.getElementById('mvcHolTitle').value,
                        subtitle: document.getElementById('mvcHolSubtitle').value,
                        total_excl_sundays: parseInt(document.getElementById('mvcHolExclSun').value, 10) || 0,
                        summer_vacation_days: parseInt(document.getElementById('mvcHolSummerDays').value, 10) || 0,
                        summer_vacation_period: document.getElementById('mvcHolSummerPeriod').value,
                        footnote: document.getElementById('mvcHolFootnote').value
                    }
                });
            };
            document.getElementById('mvcSaveMatBtn').onclick = function () { saveInstSection(this, { section: 'calendar_matrix', rows: mat }); };
        } else if (activeInstTab === 'library') {
            const lib = instState.library || {};
            const er = instState.e_resources || {};
            root.innerHTML = `
                <div class="mvc-card" style="padding:20px; margin-bottom:20px;">
                    <h3 style="margin:0 0 14px; font-size:16px; color:var(--mvc-navy);">Central Library (/library/)</h3>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
                        <div><label style="font-weight:700; font-size:12.5px;">Hero Title</label><input type="text" id="mvcLibTitle" class="mvc-input" value="${esc(lib.hero_title)}"></div>
                        <div><label style="font-weight:700; font-size:12.5px;">Subtitle (Hindi)</label><input type="text" id="mvcLibSub" class="mvc-input" value="${esc(lib.hero_subtitle)}"></div>
                        <div><label style="font-weight:700; font-size:12.5px;">OPAC URL</label><input type="url" id="mvcLibOpac" class="mvc-input" value="${esc(lib.opac_url)}"></div>
                        <div><label style="font-weight:700; font-size:12.5px;">INFLIBNET N-LIST URL</label><input type="url" id="mvcLibNlist" class="mvc-input" value="${esc(lib.nlist_url)}"></div>
                    </div>
                    <div style="margin-bottom:14px;"><label style="font-weight:700; font-size:12.5px;">Hero Description</label><textarea id="mvcLibDesc" rows="2" class="mvc-input">${esc(lib.hero_desc)}</textarea></div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;"><strong>Library KPI Stats</strong><button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddLibStatBtn">+ Add Stat</button></div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr><th>Number / Metric</th><th>Label</th><th>Description</th><th>Actions</th></tr></thead><tbody id="mvcLibStatsBody"></tbody></table></div>
                    <div style="display:flex; justify-content:flex-end; margin-top:14px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveLibBtn">💾 Save Central Library</button></div>
                </div>
                <div class="mvc-card" style="padding:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:12px;">
                        <div><h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">Digital e-Resources (/e-resources/ — Status: <span class="mvc-badge mvc-badge-draft">${esc(er.status)}</span>)</h3><div style="font-size:12px; color:var(--mvc-text-muted);">Editable ahead of publishing; saving does not alter draft status.</div></div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddErBtn">+ Add Repository</button>
                    </div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr><th>Title</th><th>Sponsor</th><th>URL</th><th>Badge</th><th style="width:65px;">Icon</th><th>Description</th><th>Actions</th></tr></thead><tbody id="mvcErBody"></tbody></table></div>
                    <div style="display:flex; justify-content:flex-end; margin-top:14px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveErBtn">💾 Save e-Resources</button></div>
                </div>
            `;
            bindGenericTable('mvcLibStatsBody', lib.stats || [], [{ key: 'num' }, { key: 'label' }, { key: 'desc' }], renderInstitutionalDataHub);
            bindGenericTable('mvcErBody', er.resources || [], [{ key: 'title' }, { key: 'sponsor' }, { key: 'url' }, { key: 'badge' }, { key: 'icon' }, { key: 'desc' }], renderInstitutionalDataHub);
            document.getElementById('mvcAddLibStatBtn').onclick = () => { lib.stats.push({ num: '', label: '', desc: '' }); renderInstitutionalDataHub(); };
            document.getElementById('mvcAddErBtn').onclick = () => { er.resources.push({ title: '', sponsor: '', url: '', badge: '', icon: '🌐', desc: '' }); renderInstitutionalDataHub(); };
            document.getElementById('mvcSaveLibBtn').onclick = function () {
                saveInstSection(this, {
                    section: 'library',
                    hero_title: document.getElementById('mvcLibTitle').value,
                    hero_subtitle: document.getElementById('mvcLibSub').value,
                    hero_desc: document.getElementById('mvcLibDesc').value,
                    opac_url: document.getElementById('mvcLibOpac').value,
                    nlist_url: document.getElementById('mvcLibNlist').value,
                    stats: lib.stats
                });
            };
            document.getElementById('mvcSaveErBtn').onclick = function () { saveInstSection(this, { section: 'e_resources', resources: er.resources, open_access: er.open_access }); };
        } else if (activeInstTab === 'vksu') {
            const v = instState.vksu_admin || {};
            const suc = instState.succession.rows || [];
            root.innerHTML = `
                <div class="mvc-card" style="padding:20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div><h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">University Administration (/university-administration/)</h3></div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddOffBtn">+ Add Officer</button>
                    </div>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:12px; margin-bottom:14px;">
                        <div><label style="font-weight:700; font-size:12px;">Governor / Chancellor Name</label><input type="text" id="mvcGovName" class="mvc-input" value="${esc(v.governor_name)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">Governor Title</label><input type="text" id="mvcGovTitle" class="mvc-input" value="${esc(v.governor_title)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">Governor Portrait URL</label><div style="display:flex; gap:4px;"><input type="url" id="mvcGovImg" class="mvc-input" value="${esc(v.governor_img)}"><button type="button" class="mvc-btn mvc-btn-outline" id="mvcPickGovBtn">📁</button></div></div>
                        <div><label style="font-weight:700; font-size:12px;">Vice-Chancellor Name</label><input type="text" id="mvcVcName" class="mvc-input" value="${esc(v.vc_name)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">VC Title</label><input type="text" id="mvcVcTitle" class="mvc-input" value="${esc(v.vc_title)}"></div>
                        <div><label style="font-weight:700; font-size:12px;">VC Portrait URL</label><div style="display:flex; gap:4px;"><input type="url" id="mvcVcImg" class="mvc-input" value="${esc(v.vc_img)}"><button type="button" class="mvc-btn mvc-btn-outline" id="mvcPickVcBtn">📁</button></div></div>
                    </div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr><th>Officer Name</th><th>Designation</th><th>Portrait URL</th><th>Actions</th></tr></thead><tbody id="mvcOffBody"></tbody></table></div>
                    <div style="display:flex; justify-content:flex-end; margin-top:14px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveVksuBtn">💾 Save University Administration</button></div>
                </div>
                <div class="mvc-card" style="padding:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div><h3 style="margin:0; font-size:16px; color:var(--mvc-navy);">Principal Succession Roll (/succession-list/)</h3></div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddSucBtn">+ Add Principal Tenure</button>
                    </div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr><th style="width:55px;">Sl</th><th>Name</th><th>Designation</th><th>Role Type</th><th>From</th><th>To</th><th>Span</th><th>Current?</th><th>Actions</th></tr></thead><tbody id="mvcSucBody"></tbody></table></div>
                    <div style="display:flex; justify-content:flex-end; margin-top:14px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveSucBtn">💾 Save Succession List</button></div>
                </div>
            `;
            document.getElementById('mvcPickGovBtn').onclick = () => openMediaPicker('Governor Photo', 'image', u => { document.getElementById('mvcGovImg').value = u; });
            document.getElementById('mvcPickVcBtn').onclick = () => openMediaPicker('VC Photo', 'image', u => { document.getElementById('mvcVcImg').value = u; });
            bindGenericTable('mvcOffBody', v.officers || [], [{ key: 'name' }, { key: 'designation' }, { key: 'img', type: 'media' }], renderInstitutionalDataHub);
            bindGenericTable('mvcSucBody', suc, [
                { key: 'sl', type: 'number' }, { key: 'name' }, { key: 'designation' }, { key: 'role_type' },
                { key: 'from_date' }, { key: 'to_date' }, { key: 'span_calc' }, { key: 'is_current', type: 'checkbox' }
            ], renderInstitutionalDataHub);
            document.getElementById('mvcAddOffBtn').onclick = () => { v.officers.push({ name: '', designation: '', img: '' }); renderInstitutionalDataHub(); };
            document.getElementById('mvcAddSucBtn').onclick = () => { suc.push({ sl: suc.length + 1, name: '', designation: 'Principal', role_type: 'Regular Principal', from_date: '', to_date: 'Present', duration_text: '', span_calc: '', duration_desc: '', is_current: false, decade: '2020s' }); renderInstitutionalDataHub(); };
            document.getElementById('mvcSaveVksuBtn').onclick = function () {
                saveInstSection(this, {
                    section: 'vksu_admin',
                    governor_name: document.getElementById('mvcGovName').value,
                    governor_title: document.getElementById('mvcGovTitle').value,
                    governor_img: document.getElementById('mvcGovImg').value,
                    vc_name: document.getElementById('mvcVcName').value,
                    vc_title: document.getElementById('mvcVcTitle').value,
                    vc_img: document.getElementById('mvcVcImg').value,
                    officers: v.officers
                });
            };
            document.getElementById('mvcSaveSucBtn').onclick = function () { saveInstSection(this, { section: 'succession', rows: suc }); };
        } else {
            const lists = instState.campus_lists || {};
            const keys = Object.keys(lists);
            if (!lists[activeCampusListKey] && keys.length) activeCampusListKey = keys[0];
            const current = lists[activeCampusListKey];
            const rows = current.mode === 'string_list'
                ? (current.rows || []).map(txt => (typeof txt === 'string' ? { text: txt } : txt))
                : (current.rows || []);
            if (current.mode === 'string_list') current._objRows = rows;

            let selectorHtml = '';
            keys.forEach(k => {
                selectorHtml += '<option value="' + esc(k) + '"' + (k === activeCampusListKey ? ' selected' : '') + '>' + esc(lists[k].label) + '</option>';
            });

            const cols = (current.fields || []).map(f => ({
                key: f,
                type: (f === 'src' || f === 'url') ? 'media' : (f === 'sr_no' ? 'number' : 'text')
            }));
            const headers = (current.fields || []).map(f => '<th>' + esc(f.toUpperCase()) + '</th>').join('');

            root.innerHTML = `
                <div class="mvc-card" style="padding:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <label style="font-weight:700; font-size:13px;">Page Dataset:</label>
                            <select id="mvcCampusListSelect" class="mvc-input" style="min-width:300px;">${selectorHtml}</select>
                        </div>
                        <button type="button" class="mvc-btn mvc-btn-outline" id="mvcAddCampusRowBtn">+ Add Item</button>
                    </div>
                    <div style="overflow-x:auto;"><table class="mvc-table" style="width:100%;"><thead><tr>${headers}<th>Actions</th></tr></thead><tbody id="mvcCampusListBody"></tbody></table></div>
                    <div style="display:flex; justify-content:flex-end; margin-top:14px;"><button type="button" class="mvc-btn mvc-btn-primary" id="mvcSaveCampusListBtn">💾 Save Selected Page List</button></div>
                </div>
            `;

            const targetRows = current.mode === 'string_list' ? current._objRows : current.rows;
            bindGenericTable('mvcCampusListBody', targetRows, cols, renderInstitutionalDataHub);
            document.getElementById('mvcCampusListSelect').onchange = function () {
                activeCampusListKey = this.value;
                renderInstitutionalDataHub();
            };
            document.getElementById('mvcAddCampusRowBtn').onclick = () => {
                const blank = {};
                (current.fields || []).forEach(f => { blank[f] = f === 'sr_no' ? (targetRows.length + 1) : ''; });
                targetRows.push(blank);
                renderInstitutionalDataHub();
            };
            document.getElementById('mvcSaveCampusListBtn').onclick = function () {
                const outRows = current.mode === 'string_list' ? targetRows.map(r => r.text || '') : targetRows;
                saveInstSection(this, { section: 'campus_list', list_key: activeCampusListKey, rows: outRows });
            };
        }
    }
    // Self-boot in both Classic WP Admin and Modern Command Center (immune to cached command-center.js)
    function initHubSelfBoot() {
        const urlSection = new URLSearchParams(window.location.search).get('section');
        if (document.getElementById('mvcClassicSanctionedApp') || urlSection === 'sanctioned-hub') {
            window.mvcLoadSanctionedHub();
        }
        if (document.getElementById('mvcClassicInstDataApp') || urlSection === 'institutional-data') {
            window.mvcLoadInstitutionalData();
        }

        const sanPane = document.getElementById('mvc-section-sanctioned-hub');
        if (sanPane && window.MutationObserver) {
            new MutationObserver(() => {
                if (sanPane.style.display !== 'none') window.mvcLoadSanctionedHub();
            }).observe(sanPane, { attributes: true, attributeFilter: ['style'] });
        }

        const instPane = document.getElementById('mvc-section-institutional-data');
        if (instPane && window.MutationObserver) {
            new MutationObserver(() => {
                if (instPane.style.display !== 'none') window.mvcLoadInstitutionalData();
            }).observe(instPane, { attributes: true, attributeFilter: ['style'] });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHubSelfBoot);
    } else {
        initHubSelfBoot();
    }
})();
