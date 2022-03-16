function showLocationTable(mainContent){
console.log(mainContent);
    var table = createHtmlElement({
        tag:"table",
        id:"locationTable",
        className:'table',
    });
    var thead = createHtmlElement({tag:"thead"});
    var tr=createTableHeader(['#','Name','Type','Head Quater'])
    thead.appendChild(tr);
    table.appendChild(thead);
    var tbody = createHtmlElement({tag:"tbody"});
    for (const i in mainContent.locations) {
        let location = mainContent.locations[i];
        switch(location.type){
            case 1:
               var hdq='Region';
                break;
            case 2:
                var hdq='Area';
                break;
            case 3:
                var hdq='Head Quaters';
                break;
            case 4:
                var  hdq='Location';
                break;
        }

        var tr=createTableBody([(parseInt(i)+1),location['name'],hdq,location.parent.name]) ;

        tbody.appendChild(tr);
    }
    table.appendChild(tbody);

    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(table);
}
