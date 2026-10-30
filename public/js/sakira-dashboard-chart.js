(() => {
    document.querySelectorAll('.db-summary-chart').forEach((chart) => {
        const originalWidth = chart.viewBox.baseVal.width;
        const attributes = [];
        chart.querySelectorAll('line, text, circle, polygon').forEach((element) => {
            ['x', 'x1', 'x2', 'cx', 'points'].forEach((name) => {
                if (element.hasAttribute(name)) attributes.push({ element, name, value: element.getAttribute(name) });
            });
        });
        const resize = () => {
            const width = Math.max(540, chart.getBoundingClientRect().width);
            const mapX = (x) => {
                if (x <= 75) return x;
                if (x === originalWidth - 40) return width - 40;
                return 105 + (x - 105) / (originalWidth - 165) * (width - 165);
            };
            chart.setAttribute('viewBox', `0 25 ${width} 265`);
            attributes.forEach(({ element, name, value }) => {
                if (name === 'points') {
                    element.setAttribute(name, value.trim().split(/\s+/).map((pair) => {
                        const [x, y] = pair.split(',').map(Number);
                        return `${mapX(x)},${y}`;
                    }).join(' '));
                } else element.setAttribute(name, mapX(Number(value)));
            });
        };
        resize();
        if ('ResizeObserver' in window) new ResizeObserver(resize).observe(chart);
        else window.addEventListener('resize', resize);
    });
})();
