<footer class="bg-black py-12 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between">
        <div class="flex items-center gap-3 mb-4 md:mb-0">
            <img class="h-8 w-auto grayscale opacity-50 hover:opacity-100 transition-opacity"
                src="{{ asset('images/alvexa-logo.png') }}" alt="Logo">
            <span class="text-gray-500 text-sm">© 2025 Alvexa Studio. Tüm hakları saklıdır.</span>
        </div>
        <div class="flex space-x-6 text-sm text-gray-500">
            <button onclick="document.getElementById('privacy-modal').showModal()"
                class="hover:text-emerald-400 transition-colors">Gizlilik Politikası</button>
            <button onclick="document.getElementById('terms-modal').showModal()"
                class="hover:text-emerald-400 transition-colors">Kullanım Şartları</button>
        </div>
    </div>
</footer>

<!-- Privacy Policy Modal -->
<dialog id="privacy-modal" class="bg-transparent p-0 w-full max-w-2xl backdrop:bg-black/80 backdrop:backdrop-blur-sm">
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-8 shadow-2xl relative max-h-[80vh] overflow-y-auto">
        <h3 class="text-2xl font-bold mb-6 text-white sticky top-0 bg-gray-900 pb-4 border-b border-white/10">Gizlilik
            Politikası</h3>
        <div class="prose prose-invert text-gray-300">
            <p>Son Güncelleme: {{ date('d.m.Y') }}</p>
            <h4>1. Veri Toplama</h4>
            <p>Alvexa olarak gizliliğinize önem veriyoruz. Uygulamamızı kullandığınızda sadece hizmetin işleyişi için
                gerekli olan minimum verileri (kullanıcı kayıt bilgileri, uygulama içi analiz verileri) topluyoruz.</p>
            <h4>2. Veri Kullanımı</h4>
            <p>Toplanan veriler, yapay zeka algoritmalarımızı geliştirmek ve size daha doğru analizler sunmak amacıyla
                kullanılır. Kişisel verileriniz asla üçüncü taraflarla paylaşılmaz.</p>
            <h4>3. Güvenlik</h4>
            <p>Verileriniz endüstri standardı şifreleme yöntemleri ile korunmaktadır.</p>
            <h4>4. İletişim</h4>
            <p>Gizlilik ile ilgili sorularınız için bizimle iletişime geçebilirsiniz.</p>
        </div>
        <div class="mt-8 text-right sticky bottom-0 bg-gray-900 pt-4 border-t border-white/10">
            <button onclick="document.getElementById('privacy-modal').close()"
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-lg font-medium transition-colors">Kapat</button>
        </div>
    </div>
</dialog>

<!-- Terms Modal -->
<dialog id="terms-modal" class="bg-transparent p-0 w-full max-w-2xl backdrop:bg-black/80 backdrop:backdrop-blur-sm">
    <div class="bg-gray-900 border border-white/10 rounded-2xl p-8 shadow-2xl relative max-h-[80vh] overflow-y-auto">
        <h3 class="text-2xl font-bold mb-6 text-white sticky top-0 bg-gray-900 pb-4 border-b border-white/10">Kullanım
            Şartları</h3>
        <div class="prose prose-invert text-gray-300">
            <p>Son Güncelleme: {{ date('d.m.Y') }}</p>
            <h4>1. Hizmetin Kabulü</h4>
            <p>Alvexa uygulamasını indirerek ve kullanarak bu şartları kabul etmiş sayılırsınız.</p>
            <h4>2. Sorumluluk Reddi</h4>
            <p>Bu uygulama sadece eğlence ve analiz amaçlıdır. Kumar veya bahis tavsiyesi niteliği taşımaz. Kullanımdan
                doğabilecek maddi kayıplardan Alvexa sorumlu tutulamaz.</p>
            <h4>3. Lisans ve Erişim</h4>
            <p>Uygulama kullanımınız, satın aldığınız veya size tanımlanan lisans süresi ile sınırlıdır.</p>
            <h4>4. Değişiklikler</h4>
            <p>Alvexa, kullanım şartlarını dilediği zaman değiştirme hakkını saklı tutar.</p>
        </div>
        <div class="mt-8 text-right sticky bottom-0 bg-gray-900 pt-4 border-t border-white/10">
            <button onclick="document.getElementById('terms-modal').close()"
                class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-lg font-medium transition-colors">Kapat</button>
        </div>
    </div>
</dialog>