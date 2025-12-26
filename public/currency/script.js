class UpdaterCurrency {
    oldStates = []
    updateTime = null
    url = null;
    ratesBox = null;


    constructor(url) {
        this.url = url;
        this.sendRequest()
            .then((jsonData) => {
                jsonData.forEach((data) => {
                    this.oldStates.push({'name': data['name'], 'oldRate': data['oldRate'], 'code': data['code']});
                })
            });
    }

    init(updateTime) {
        this.updateTime = updateTime;
        this.ratesBox = document.querySelector('.rates_box');
        this.updater();
    }

    updater() {
        this.sendRequest()
            .then(jsonData => {
                let newBox = '';
                for (let index = 0; index < jsonData.length; index++) {
                    newBox += `<p class="rates_item" data-index="${index}">${jsonData[index]['name']} ${jsonData[index]['code']} ${jsonData[index]['rate']}`;

                    if (this.oldStates[index] != null && this.oldStates[index]['oldRate'] < jsonData[index]['rate']) {
                        newBox += ' <span class="rates_update up">↑</span>';
                    } else if (this.oldStates[index] != null && this.oldStates[index]['oldRate'] > jsonData[index]['rate']) {
                        newBox += ' <span class="rates_update down">↓</span>';
                    } else if (this.oldStates[index] != null) {
                        const pItem = document.querySelector(`.rates_item[data-index="${index}"]`);
                        const spanContext = pItem.querySelector('.rates_update');
                        newBox += ` <span class="${spanContext.className}">${spanContext.innerHTML}<span>`;
                    } else {
                        newBox += ` <span class="rates_update">.<span>`;
                    }
                    this.oldStates[index] = {...jsonData[index]};
                    newBox += `</p>\n`;
                }

                this.ratesBox.innerHTML = newBox;
            })
            .catch((erorr) => {
                console.error("Update request error");
                console.error(erorr)
            })
            .finally(() => {
                setTimeout(() => {
                    this.updater();
                }, this.updateTime);
            });
    }


    async sendRequest() {
        try {
            const response = await fetch(this.url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error: ${response.status}`);
            }

            return await response.json();
        } catch (e) {
            console.error('Currency update error:', e);
            return null;
        }
    }
}



document.addEventListener('DOMContentLoaded', function () {
    const updater = new UpdaterCurrency("/currency/ajax");
    updater.init(1000);

    const form = document.getElementById('currencyForm');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const data = {
            name: form.name.value,
            code: form.code.value,
            rate: parseFloat(form.rate.value)
        };

        try {
            const response = await fetch('/currency/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();
        } catch (err) {
            console.error(err);
        }
    });
});
