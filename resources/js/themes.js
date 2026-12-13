import { ref } from "vue"
import './bootstrap';
import '../css/app.css';

localStorage.setItem('themes', localStorage.getItem('themes') || JSON.stringify({
  topbar: 'bg-orange-500 text-slate-100 hover:bg-cyan-600 transition-all ease-in-out duration-150',
  sidebar: 'bg-white text-slate-800 hover:bg-slate-100 hover:text-rose-900 active:text-rose-900 transition-all ease-in-out duration-150',
  link: 'bg-white text-slate-600 hover:bg-slate-100 hover:text-black transition-all ease-in-out duration-150'
}))

const themes = ref(JSON.parse(localStorage.getItem('themes')))

const set = (key, val) => {
  themes.value[key] = val
  localStorage.setItem('themes', JSON.stringify(themes.value))
}

const get = (key, def) => themes.value[key] || def

export default {
  ...themes.value, set, get
}
