function showDoctorTable(mainContent){
    var table = document.createElement("table");
    table.id="DoctorTable";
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
    var th = document.createElement("th");
    th.innerHTML = 'Status';
    tr.appendChild(th);
    var th = document.createElement("th");
    th.innerHTML = 'Action';
    tr.appendChild(th);
    table.appendChild(tr);

    mainContent.doctors.forEach(element => {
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

        // status
        var td = document.createElement("td");//tablerow create
        var div = document.createElement("div");//div create with class
        if(element.status=='0')
        {
            div.className="button_area off";
        }
        else{
            div.className="button_area";
        }
        div.dataset.url=mainContent.url+"/"+element.id+"/status";
        var button_div = document.createElement("div");//inner div create with class and id
        button_div.className="button";
        button_div.id="ball";

        div.appendChild(button_div) ;
        td.appendChild(div);

        var input = document.createElement("input");//input create
        input.type="hidden";
        input.value=element.status;
        input.id="ball";

        td.appendChild(input);
        tr.appendChild(td);
        var td = document.createElement("td");
        var img = document.createElement("img");
        img.src='image/edit.svg';
        img.style='width:1em';
        //TODO
        img.dataset.url=mainContent.url+"/"+element.id;
        td.appendChild(img);
        tr.appendChild(td);
        table.appendChild(tr);
    });


    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(table);
}
