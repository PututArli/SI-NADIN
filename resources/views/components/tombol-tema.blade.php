<button type="button" @click="toggleTheme()" {{ $attributes->merge(['class' => 'btn-secondary']) }}>
    <span x-text="isDark ? 'Mode Terang' : 'Mode Gelap'">Mode Gelap</span>
</button>
