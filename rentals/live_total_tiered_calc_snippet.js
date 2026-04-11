
<script>
async function fetchTieredPrices() {
    const res = await fetch('get_tiered_prices.php');
    return await res.json();
}

document.addEventListener("DOMContentLoaded", async () => {
    const prices = await fetchTieredPrices();
    const qtyInputs = document.querySelectorAll("select[name^='item_qty']");
    const startInput = document.querySelector("input[name='start']");
    const endInput = document.querySelector("input[name='end']");
    const totalBox = document.getElementById("totalPrice");

    function calculateDuration(start, end) {
        const s = new Date(start);
        const e = new Date(end);
        const ms = e - s;
        return ms / (1000 * 60 * 60); // hours
    }

    function getBestPrice(itemPrices, hours) {
        let best = null;
        for (const tier of itemPrices) {
            if (hours >= tier.hours) {
                if (!best || tier.hours > best.hours) {
                    best = tier;
                }
            }
        }
        return best ? best.price : 0;
    }

    function updateTotal() {
        const hours = calculateDuration(startInput.value, endInput.value);
        if (!hours || hours <= 0) {
            totalBox.textContent = "₡0.00";
            return;
        }

        let total = 0;
        qtyInputs.forEach(input => {
            const qty = parseInt(input.value);
            const itemID = input.name.match(/\[(\d+)\]/)[1];
            if (qty && prices[itemID]) {
                const bestPrice = getBestPrice(prices[itemID], hours);
                total += bestPrice * qty;
            }
        });

        totalBox.textContent = "₡" + total.toLocaleString(undefined, { minimumFractionDigits: 2 });
    }

    startInput.addEventListener("change", updateTotal);
    endInput.addEventListener("change", updateTotal);
    qtyInputs.forEach(input => input.addEventListener("change", updateTotal));
});
</script>
