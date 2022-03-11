function showCipTable(mainContent){
    console.log(mainContent.type);
    var table = document.createElement("table");
    table.id="CipTable";
    table.className="table";
    var tr = document.createElement("tr");
    var th = document.createElement("th");
    th.innerHTML = '#';
    tr.appendChild(th);
    var th = document.createElement("th");
    th.innerHTML = 'Name';
    tr.appendChild(th);
    var th = document.createElement("th");
    th.innerHTML = 'Email';
    tr.appendChild(th);
    var th = document.createElement("th");
    th.innerHTML = 'Phone Number';
    tr.appendChild(th);
    var th = document.createElement("th");
    th.innerHTML = 'Location';
    tr.appendChild(th);
    var th = document.createElement("th");
    th.innerHTML = 'Specialisation';
    tr.appendChild(th);
    var th = document.createElement("th");
    th.innerHTML = 'Category';
    tr.appendChild(th);
    table.appendChild(tr);

    mainContent.cips.forEach(element => {
        console.log(element);
        var tr = document.createElement("tr");
        var td = document.createElement("td");
        td.innerHTML = element.id;
        tr.appendChild(td);
        var td = document.createElement("td");
        td.innerHTML = element.name;
        tr.appendChild(td);
        var td = document.createElement("td");
        td.innerHTML = element.email;
        tr.appendChild(td);
        var td = document.createElement("td");
        td.innerHTML = element.phone;
        tr.appendChild(td);
        var td = document.createElement("td");
        td.innerHTML = element.location.name;
        tr.appendChild(td);
        var td = document.createElement("td");
        td.innerHTML = element.doctor.speciality;
        tr.appendChild(td);
        var td = document.createElement("td");
        td.innerHTML = element.doctor.category;
        tr.appendChild(td);
        table.appendChild(tr);
    });


    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(table);
}
