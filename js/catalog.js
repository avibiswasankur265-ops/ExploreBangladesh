var catalogCategory = "destinations";
var catalogLinks = document.querySelectorAll(".catalog-nav a");
var catalogSections = document.querySelectorAll(".catalog-section");
var catalogSearch = document.getElementById("catalog-search");

function chooseCategory(category) {
    if (category == "all" || document.getElementById(category) && document.getElementById(category).classList.contains("catalog-section")) {
        catalogCategory = category;
    } else {
        catalogCategory = "destinations";
    }
    document.getElementById("catalog-category").value = catalogCategory;
    for (var i = 0; i < catalogLinks.length; i++) {
        if (catalogLinks[i].getAttribute("data-category") == catalogCategory) {
            catalogLinks[i].classList.add("active");
            catalogLinks[i].setAttribute("aria-current", "true");
        } else {
            catalogLinks[i].classList.remove("active");
            catalogLinks[i].removeAttribute("aria-current");
        }
    }
    filterCatalog();
}

function filterCatalog() {
    var keyword = catalogSearch.value.toLowerCase().trim();
    var count = 0;
    for (var i = 0; i < catalogSections.length; i++) {
        var section = catalogSections[i];
        var records = section.querySelectorAll(".record");
        var visible = 0;
        for (var j = 0; j < records.length; j++) {
            var match = records[j].textContent.toLowerCase().indexOf(keyword) != -1;
            records[j].hidden = !match;
            if (match) visible++;
        }
        var selected = catalogCategory == "all" || section.id == catalogCategory;
        section.hidden = !selected || visible == 0;
        if (selected) count += visible;
    }
    document.getElementById("catalog-count").textContent = count + (count == 1 ? " listing found" : " listings found");
    document.getElementById("catalog-empty").hidden = count != 0;
}

var parameters = new URLSearchParams(window.location.search);
var initialCategory = parameters.get("category") || window.location.hash.substring(1) || (catalogSearch.value ? "all" : "destinations");
chooseCategory(initialCategory);
for (var i = 0; i < catalogLinks.length; i++) {
    catalogLinks[i].onclick = function(event) {
        event.preventDefault();
        chooseCategory(this.getAttribute("data-category"));
        var url = new URL(window.location.href);
        url.searchParams.set("category", catalogCategory);
        if (catalogSearch.value) url.searchParams.set("q", catalogSearch.value);
        else url.searchParams.delete("q");
        url.hash = "";
        window.history.replaceState(null, "", url);
    };
}
catalogSearch.oninput = filterCatalog;
