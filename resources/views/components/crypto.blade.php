<section id="crypto-prices" class="py-16 bg-gradient-to-b from-gray-900 to-black" 
         style="background-image: url('https://www.transparenttextures.com/patterns/crypto.png'); background-blend-mode: overlay; background-size: 400px; background-color: rgba(17, 24, 39, 0.95);">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-white mb-10">Harga Kripto Terkini</h2>
        <div id="crypto-container" class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <p id="crypto-loading" class="text-gray-300 md:col-span-3">Memuat harga kripto...</p>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const apiUrl = 'https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,dogecoin&vs_currencies=idr&include_24hr_change=true';
        const cryptoContainer = document.getElementById('crypto-container');
        const loadingElement = document.getElementById('crypto-loading'); 

        const coinDetails = {
            'bitcoin': { name: 'Bitcoin', logo: 'https://assets.coingecko.com/coins/images/1/large/bitcoin.png' },
            'ethereum': { name: 'Ethereum', logo: 'https://assets.coingecko.com/coins/images/279/large/ethereum.png' },
            'dogecoin': { name: 'Dogecoin', logo: 'https://assets.coingecko.com/coins/images/5/large/dogecoin.png' }
        };

        const fetchCryptoData = () => {
            fetch(apiUrl)
                .then(response => {
                    if (!response.ok) throw new Error('Gagal mengambil data');
                    return response.json();
                })
                .then(data => {
                    cryptoContainer.innerHTML = '';
                    if (loadingElement) loadingElement.style.display = 'none';

                    Object.keys(data).forEach(coinId => {
                        const coinData = data[coinId];
                        const details = coinDetails[coinId];
                        const price = coinData.idr;
                        const change = coinData.idr_24h_change;

                        const isPositive = change >= 0;
                        const changeColorClass = isPositive ? 'text-green-400' : 'text-red-400';
                        const changeIcon = isPositive ? '▲' : '▼';

                        const formattedPrice = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        }).format(price);

                        cryptoContainer.innerHTML += `
                            <div class="bg-gray-800 p-6 rounded-lg shadow-xl flex items-center space-x-4 transition transform hover:scale-105 duration-300">
                                <img src="${details.logo}" alt="${details.name}" class="w-12 h-12">
                                <div class="text-left">
                                    <h4 class="text-xl font-bold text-white">${details.name}</h4>
                                    <p class="text-2xl text-white">${formattedPrice}</p>
                                    <p class="text-sm ${changeColorClass}">
                                        ${changeIcon} ${change.toFixed(2)}% (24j)
                                    </p>
                                </div>
                            </div>
                        `;
                    });
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    cryptoContainer.innerHTML = '<p class="text-red-500 md:col-span-3">Gagal memuat data kripto.</p>';
                });
        };

        fetchCryptoData();
        setInterval(fetchCryptoData, 60000); 
    });
</script>
@endpush