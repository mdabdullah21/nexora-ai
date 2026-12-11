@extends('layouts.app', ['active' => 'assistant', 'initials' => 'MA'])

@section('title', 'AI Assistant — NEXORA AI')

@section('content')
    <div style="display:grid;grid-template-columns:220px minmax(0,1fr) 250px;gap:18px;align-items:start">
        {{-- Left: Chat History --}}
        <div class="card" style="padding:14px;display:flex;flex-direction:column;gap:12px;position:sticky;top:84px">
            <form method="POST" action="{{ route('ai.assistant.clear') }}">
                @csrf
                <button type="submit" class="btn btn-p" style="width:100%;justify-content:center;height:38px">+ New chat</button>
            </form>
            <div class="lbl" style="font-size:11px;margin-top:4px">Today</div>
            <div style="display:flex;flex-direction:column;gap:4px;font-size:13px">
                <div style="padding:8px 10px;border-radius:8px;background:#EEF0FF;color:#4338CA;font-weight:600">কোন টিম পিছিয়ে আছে?</div>
                <div style="padding:8px 10px;border-radius:8px" class="muted">Atlas delay forecast</div>
            </div>
            <div class="lbl" style="font-size:11px;margin-top:4px">This Week</div>
            <div style="display:flex;flex-direction:column;gap:4px;font-size:13px" class="muted">
                <div style="padding:6px 10px">October KPI report</div>
                <div style="padding:6px 10px">Leave policy questions</div>
                <div style="padding:6px 10px">Hiring plan for Q1</div>
            </div>
        </div>

        {{-- Center: Interactive Chat --}}
        <section style="display:flex;flex-direction:column;gap:14px;font-family:'Noto Sans Bengali',Inter,sans-serif">
            <div id="chat-box" style="display:flex;flex-direction:column;gap:14px">
                <div style="align-self:flex-end;max-width:78%;padding:11px 15px;border-radius:14px 14px 4px 14px;background:#4F46E5;color:#fff;font-size:14px">
                    এই মাসে কোন টিম পিছিয়ে আছে, আর কেন?
                </div>

                <div class="card" style="padding:16px;display:flex;flex-direction:column;gap:12px">
                    <div style="font-size:14px;line-height:1.65">
                        <strong>টিম B (ডেলিভারি)</strong> এই মাসে সবচেয়ে পিছিয়ে — KPI <strong>৬৪%</strong>, লক্ষ্য ৮০%। মূল কারণ সময়মতো কাজ শেষ না হওয়া: খোলা ২৩টি টাস্কের ৯টি overdue, যার ৬টি Atlas প্রজেক্টের।
                    </div>
                    <div style="border:1px solid #E6E8EE;border-radius:10px;overflow:hidden">
                        <table>
                            <thead><tr><th>Team</th><th>KPI</th><th>On-time</th><th>Overdue</th></tr></thead>
                            <tbody>
                                <tr><td style="font-weight:600">Team B · Delivery</td><td style="color:#DC2626;font-weight:700">64%</td><td>58%</td><td>9</td></tr>
                                <tr><td style="font-weight:600">Team D · Sales</td><td style="color:#B45309;font-weight:700">79%</td><td>78%</td><td>3</td></tr>
                                <tr><td style="font-weight:600">Company average</td><td style="color:#047857;font-weight:700">81%</td><td>81%</td><td>—</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="padding:12px;border-radius:10px;background:#F5F5FF;border:1px solid #DCDDFB;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                        <div style="font-size:13px"><strong>Suggested action:</strong> ৬টি overdue টাস্ক Tahmid ও Lamia-কে দেওয়া যায়।</div>
                        <a href="{{ route('ai.approvals') }}" class="btn btn-p" style="height:34px;padding:0 14px;font-size:13px">Review plan</a>
                    </div>
                </div>

                <div style="align-self:flex-end;max-width:78%;padding:11px 15px;border-radius:14px 14px 4px 14px;background:#4F46E5;color:#fff;font-size:14px">
                    Show Team B's attendance trend for the last 3 months.
                </div>

                <div class="card" style="padding:16px;display:flex;flex-direction:column;gap:12px">
                    <div style="font-size:14px;font-weight:600">Team B · weekly attendance, Sep – Nov</div>
                    <div><span class="pill" style="background:#F1F5F9;color:#475569;font-size:11.5px">Report: attendance_trend · team=B · 12 weeks</span></div>
                    <div style="display:flex;align-items:flex-end;gap:6px;height:105px;padding-top:8px">
                        @foreach([84,78,92,84,72,78,60,66,78,84,78,92] as $idx => $h)
                            <div style="flex:1;height:{{ $h }}%;border-radius:5px 5px 0 0;background:{{ $idx === 6 ? '#F59E0B' : '#4F46E5' }}"></div>
                        @endforeach
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:11px" class="muted"><span>Sep W1</span><span>Oct W1</span><span>Nov W1</span><span>Nov W4</span></div>
                    <div style="font-size:13px;line-height:1.55" class="muted">Attendance held between 90% and 94%. The dip in late October (89%) matches the Durga Puja week. It is not the cause of the KPI drop.</div>
                    <div style="display:flex;gap:8px">
                        <a href="{{ route('dashboard') }}" class="btn" style="height:32px;padding:0 12px;font-size:12px">Add to dashboard</a>
                        <a href="{{ route('ai.report') }}" target="_blank" class="btn" style="height:32px;padding:0 12px;font-size:12px">Export PDF</a>
                    </div>
                </div>

                @foreach($messages as $m)
                    @if($m->role === 'user')
                        <div style="align-self:flex-end;max-width:78%;padding:11px 15px;border-radius:14px 14px 4px 14px;background:#4F46E5;color:#fff;font-size:14px">{{ $m->content }}</div>
                    @else
                        <div class="card" style="padding:16px;font-size:14px;line-height:1.6">
                            <div><strong>NEXORA AI:</strong> {{ $m->content }}</div>
                            @if($m->report_html)
                                {!! $m->report_html !!}
                                <a href="{{ route('ai.report') }}" target="_blank" class="btn" style="height:32px;padding:0 12px;font-size:12px;margin-top:10px">🖨️ Open Clean PDF Report</a>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Sticky Bottom Prompt Chips & Input Bar --}}
            <div style="position:sticky;bottom:0;z-index:10;background:#F6F7F9;padding:10px 0 6px;display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    @foreach(['Generate November performance report', 'Which projects are at risk?', 'আজকের মিটিং নোট সারাংশ করো', 'Who is close to burnout?'] as $chip)
                        <button type="button" onclick="sendPrompt(@json($chip))" class="btn" style="height:32px;padding:0 12px;font-size:12px;border-radius:999px">{{ $chip }}</button>
                    @endforeach
                </div>

                <form onsubmit="event.preventDefault(); const i=document.getElementById('ai-input'); if(i.value.trim()){ sendPrompt(i.value.trim()); i.value=''; }" class="card" style="padding:14px 16px;border-color:#C7D2FE;display:flex;flex-direction:column;gap:12px">
                    <input id="ai-input" type="text" placeholder="Ask about your teams, projects, attendance or KPIs... (বাংলাতেও লিখতে পারেন)" style="width:100%;border:0;outline:none;background:transparent;font-size:14px;color:inherit">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap">
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                            <input id="ai-file" type="file" style="display:none" onchange="if(this.files[0]){const i=document.getElementById('ai-input');i.value=(i.value?i.value+' ':'')+'[File: '+this.files[0].name+']';i.focus();}">
                            <button type="button" title="Attach file" onclick="document.getElementById('ai-file').click()" style="width:32px;height:32px;border-radius:8px;border:1px solid #E6E8EE;background:transparent;cursor:pointer">📎</button>
                            <button type="button" id="mic-btn" title="Voice input" onclick="toggleVoice()" style="width:32px;height:32px;border-radius:8px;border:1px solid #E6E8EE;background:transparent;cursor:pointer">🎤</button>
                            <button type="button" onclick="const l=['Auto language','বাংলা','English'];this.textContent=l[(l.indexOf(this.textContent)+1)%3]" class="pill" style="border:0;cursor:pointer;background:#F1F5F9;color:#334155;font-size:11.5px">Auto language</button>
                            <button type="button" onclick="const m=this.textContent==='Names masked';this.textContent=m?'Names visible':'Names masked';this.style.background=m?'#FFFBEB':'#ECFDF5';this.style.color=m?'#B45309':'#047857'" class="pill" style="border:0;cursor:pointer;background:#ECFDF5;color:#047857;font-size:11.5px">Names masked</button>
                        </div>
                        <button type="submit" class="btn btn-p" style="height:36px;padding:0 16px;font-size:13px">Send ➤</button>
                    </div>
                </form>
                <div class="muted" style="text-align:center;font-size:11.5px">NEXORA AI reads data you have permission to see. It suggests; you decide. Every answer is logged.</div>
            </div>
        </section>

        {{-- Right: Data Access & Tools --}}
        <div style="display:flex;flex-direction:column;gap:14px;position:sticky;top:84px">
            <div class="card" style="padding:16px;display:flex;flex-direction:column;gap:8px;font-size:13px">
                <div class="lbl">Data Access</div>
                <div style="color:#047857">✓ KPI &amp; performance</div>
                <div style="color:#047857">✓ Tasks &amp; projects</div>
                <div style="color:#047857">✓ Attendance &amp; leave</div>
                <div class="muted">− Salary data (blocked)</div>
                <div class="muted">− Personal contacts (masked)</div>
            </div>

            <div class="card" style="padding:16px;display:flex;flex-direction:column;gap:8px;font-size:13px">
                <div class="lbl">This Conversation</div>
                <div style="display:flex;justify-content:space-between"><span class="muted">Model</span><strong>NEXORA-v2</strong></div>
                <div style="display:flex;justify-content:space-between"><span class="muted">Tools used</span><strong id="tools-count">3</strong></div>
                <div style="display:flex;justify-content:space-between"><span class="muted">Tokens</span><strong id="tokens-count">4,812</strong></div>
                <div style="height:6px;border-radius:99px;background:#EEF0F4;margin-top:4px"><div class="anim-bar" style="width:38%;height:6px;border-radius:99px;background:#4F46E5"></div></div>
            </div>

            <div class="card" style="padding:16px;display:flex;flex-direction:column;gap:6px;font-size:12px">
                <div class="lbl">Tools Called</div>
                <code style="padding:4px 8px;border-radius:6px;background:#F8F9FB">getTeamKpis(period=Nov)</code>
                <code style="padding:4px 8px;border-radius:6px;background:#F8F9FB">getOverdueTasks(team=B)</code>
                <code style="padding:4px 8px;border-radius:6px;background:#F8F9FB">getReportData(attendance)</code>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    async function sendPrompt(text) {
        const box = document.getElementById('chat-box');
        const userMsg = document.createElement('div');
        userMsg.style.cssText = 'align-self:flex-end;max-width:78%;padding:11px 15px;border-radius:14px 14px 4px 14px;background:#4F46E5;color:#fff;font-size:14px';
        userMsg.textContent = text;
        box.appendChild(userMsg);

        const res = await fetch('{{ route('ai.assistant.send') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: text })
        });
        const data = await res.json();
        const m = data.message;

        const aiMsg = document.createElement('div');
        aiMsg.className = 'card';
        aiMsg.style.cssText = 'padding:16px;font-size:14px;line-height:1.6';
        aiMsg.innerHTML = '<div><strong>NEXORA AI:</strong> ' + m.content.replace(/</g, '&lt;') + '</div>'
            + (m.report_html ? m.report_html + '<a href="{{ route('ai.report') }}" target="_blank" class="btn" style="height:32px;padding:0 12px;font-size:12px;margin-top:10px">🖨️ Open Clean PDF Report</a>' : '');
        box.appendChild(aiMsg);

        const tc = document.getElementById('tools-count');
        tc.textContent = Number(tc.textContent) + 1;
        aiMsg.scrollIntoView({ behavior: 'smooth', block: 'end' });
    }

    function toggleVoice() {
        const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        const btn = document.getElementById('mic-btn');
        if (!SR) { alert('Voice input is supported in Chrome/Edge.'); return; }
        const rec = new SR();
        rec.lang = 'bn-BD';
        btn.style.background = '#FEE2E2';
        rec.onresult = (e) => {
            document.getElementById('ai-input').value = e.results[0][0].transcript;
        };
        rec.onend = () => { btn.style.background = 'transparent'; };
        rec.start();
    }
</script>
@endpush
