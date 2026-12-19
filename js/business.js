function searchOffers() {
    let keyword = document.getElementById("keyword").value;
    let output = document.getElementById("search-result");
    output.textContent = "Searching...";
    var xttp=new XMLHttpRequest();
    xttp.onreadystatechange = function() {
        if (this.readyState == 4 && document.getElementById("keyword").value == keyword) {
            if (this.status == 200) {
                try {
                    let response = JSON.parse(this.responseText);
                    output.textContent = "";
                    if (!response.success) output.textContent = response.message;
                    else if (response.data.length == 0) output.textContent = "No matching records.";
                    else {
                        for (let i = 0; i < response.data.length; i++) {
                            let row = response.data[i];
                            let item = document.createElement("p");
                            item.textContent = row.title + " | " + row.discounted_price + " | " + row.status;
                            output.appendChild(item);
                        }
                    }
                } catch (error) { output.textContent = "Invalid server response."; }
            } else output.textContent = "Search unavailable or access denied.";
        }
    };
    xttp.open("GET", "../../control/business/business_search_control.php?searchkey=" + encodeURIComponent(keyword), true);
    xttp.send();
}
function calculateDiscount() {
    let price = Number(document.getElementsByName("original_price")[0].value);
    let discount = Number(document.getElementsByName("discount")[0].value);
    document.getElementById("discounted-price").textContent = (price * (1-discount/100)).toFixed(2) + " BDT";
}
if (document.getElementById("discounted-price")) {
    document.getElementsByName("original_price")[0].oninput = calculateDiscount;
    document.getElementsByName("discount")[0].oninput = calculateDiscount;
    calculateDiscount();
}
