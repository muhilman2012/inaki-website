@foreach(['berita' => 'Berita', 'informasi' => 'Informasi Keanggotaan', 'faq' => 'FAQ Keanggotaan'] as $typeKey => $label)
    <li>
        <a href="{{ route('admin.content.index', $typeKey) }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->route('type') === $typeKey ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">{{ $label }}</a>
    </li>
@endforeach
