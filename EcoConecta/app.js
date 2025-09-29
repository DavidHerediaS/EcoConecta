
const tabla=document.querySelector('usuarios tbody');
async function cargarUsuarios(){
    try{
        const res = await fetch('https://jsonplaceholder.typicode.com/users');
        if (!res.ok) throw new Error('Error al cargar los usuarios');
        const data = await res.json();
        tabla.innerHTML='';
        data.forEach(u=>{
            const tr = document.createElement('tr');
            tr.innerHTML=`<td${u.id}</td><td>{u.name}</td><td>{u.mail}</td>`;
            tabla.appendChild(tr);
        });
    } catch (e) {
        console.error(e);
        alert('No se pudieron cargar los usuarios');
    }
}
document.addEventListener ('DOMContentLoaded', cargarUsusarios);