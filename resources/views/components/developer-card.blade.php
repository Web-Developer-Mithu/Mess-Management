@php
    $brand = \App\Models\SiteSetting::getCurrent();
    $devName = $brand->developer_name ?: 'Hasan Mahmud';
    $devTitle = $brand->developer_title ?: 'Managing Director';
    $devTagline = $brand->developer_tagline ?: 'Smart Soft Ltd.';
    $avatarSrc = $brand->avatar_path
        ? asset('storage/' . $brand->avatar_path)
        : ($brand->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($devName).'&background=fbbf24&color=0f172a&size=128');
@endphp

<footer class="mt-8 mb-6 w-full px-2 sm:px-4" style="font-family: inherit;">
    <div style="background: #0c152d; border-radius: 20px; padding: 16px 20px; max-width: 820px; margin: 0 auto; display: flex; align-items: center; justify-content: center; gap: 14px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3); flex-wrap: wrap;">
        
        <!-- SPONSORED BADGE -->
        <div style="flex-shrink: 0;">
            <div style="border: 1.5px solid #d97706; border-radius: 8px; padding: 6px 14px; background: transparent; display: inline-flex; align-items: center; justify-content: center;">
                <span style="color: #f59e0b; font-size: 11px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase;">
                    SPONSORED
                </span>
            </div>
        </div>

        <!-- MAIN CARD -->
        <div style="flex: 1; min-width: 280px; max-width: 650px; background: #152e59; border: 1.5px solid #d97706; border-radius: 20px; padding: 12px 18px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                
                <!-- AVATAR (Fixed small circle, guaranteed size) -->
                <div style="width: 50px; height: 50px; min-width: 50px; max-width: 50px; min-height: 50px; max-height: 50px; border-radius: 50%; overflow: hidden; flex-shrink: 0; border: 2px solid rgba(251, 191, 36, 0.4); display: flex; align-items: center; justify-content: center; background: #0c152d;">
                    <img src="{{ $avatarSrc }}"
                         alt="{{ $devName }}"
                         style="width: 50px; height: 50px; min-width: 50px; max-width: 50px; min-height: 50px; max-height: 50px; border-radius: 50%; object-fit: cover; display: block;" />
                </div>

                <!-- INFO COLUMN -->
                <div style="flex: 1; min-width: 180px;">
                    <!-- Developer Name -->
                    <div style="color: #fbbf24; font-size: 17px; font-weight: 700; line-height: 1.2; letter-spacing: 0.2px;">
                        {{ $devName }}
                    </div>

                    <!-- Title & Tagline -->
                    <div style="color: #93c5fd; font-size: 12.5px; font-weight: 400; margin-top: 3px; line-height: 1.3;">
                        {{ $devTitle }}@if($devTagline) <span style="opacity: 0.6; margin: 0 4px;">·</span> {{ $devTagline }}@endif
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px; flex-wrap: wrap;">
                        @if (!empty($brand->phone))
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $brand->phone) }}"
                               style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(147, 197, 253, 0.3); border-radius: 20px; padding: 4px 12px; font-size: 11.5px; font-weight: 500; color: #bae6fd; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: all 0.2s ease;">
                                <svg style="width: 12px; height: 12px; color: #34d399;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span>{{ $brand->phone }}</span>
                            </a>
                        @endif

                        @if (!empty($brand->facebook_url))
                            <a href="{{ $brand->facebook_url }}" target="_blank" rel="noopener noreferrer"
                               style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(147, 197, 253, 0.3); border-radius: 20px; padding: 4px 12px; font-size: 11.5px; font-weight: 500; color: #bae6fd; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: all 0.2s ease;">
                                <svg style="width: 12px; height: 12px; color: #60a5fa;" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
                                </svg>
                                <span>Facebook</span>
                            </a>
                        @endif

                        @if (!empty($brand->whatsapp_url))
                            <a href="{{ $brand->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                               style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(147, 197, 253, 0.3); border-radius: 20px; padding: 4px 12px; font-size: 11.5px; font-weight: 500; color: #bae6fd; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: all 0.2s ease;">
                                <svg style="width: 12px; height: 12px; color: #4ade80;" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.89-4.443 9.893-9.892.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.738-.974zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                                <span>WhatsApp</span>
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</footer>
