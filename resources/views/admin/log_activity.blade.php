<div style="padding: 30px; font-family: sans-serif;">
    <div style="padding: 30px; font-family: sans-serif;">
    <!-- Tombol Kembali -->
    <a href="{{ route('admin.dashboard') }}" style="display: inline-block; margin-bottom: 15px; padding: 8px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
        &larr; Kembali ke Dashboard
    </a>

    <h2 style="margin-bottom: 20px; color: #333;">📜 Pantau Riwayat Aktivitas</h2>

    <table style="width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background-color: #4a90e2; color: white; text-align: left;">
                <th style="padding: 15px;">Waktu</th>
                <th style="padding: 15px;">Aksi</th>
                <th style="padding: 15px;">User</th>
                <th style="padding: 15px;">Perubahan Detail</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px; color: #666;">{{ $log->created_at->format('d M Y, H:i') }}</td>
                <td style="padding: 12px;">
                    <span style="padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold;
                        {{ $log->event == 'created' ? 'background: #d4edda; color: #155724;' :
                           ($log->event == 'updated' ? 'background: #fff3cd; color: #856404;' : 'background: #f8d7da; color: #721c24;') }}">
                        {{ strtoupper($log->event) }}
                    </span>
                </td>
                <td style="padding: 12px; font-weight: 500;">{{ $log->causer->name ?? 'System' }}</td>
                <td style="padding: 12px; font-size: 13px;">
                    @if($log->changes)
                        <div style="max-height: 100px; overflow-y: auto; background: #f8f9fa; padding: 10px; border-left: 3px solid #4a90e2;">
                            @if(isset($log->changes['old']))
                                <strong>Lama:</strong> {{ json_encode($log->changes['old']) }}<br>
                            @endif
                            <strong>Baru:</strong> {{ json_encode($log->changes['attributes'] ?? $log->changes) }}
                        </div>
                    @else
                        <span style="color: #999;">Tidak ada perubahan data</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>


    <div style="margin-top: 20px;">
        {{ $logs->links() }}
    </div>
</div>
