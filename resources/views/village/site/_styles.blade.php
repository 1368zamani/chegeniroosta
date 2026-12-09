<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Vazirmatn', Tahoma, sans-serif; background: #F0FFF8; color: #0E2A1F; line-height: 1.8; }
.wrap { max-width: 720px; margin: 2rem auto; padding: 0 1rem; }
.card { background: #fff; border-radius: 14px; box-shadow: 0 4px 20px rgba(0,0,0,.06); padding: 2rem; }
.back { display: inline-block; margin-bottom: 1rem; color: #00A872; text-decoration: none; font-size: .9rem; }
.back:hover { text-decoration: underline; }
h1 { color: #00A872; font-size: 1.5rem; margin-bottom: .5rem; }
.subtitle { color: #4F6A5E; font-size: .9rem; margin-bottom: 1.5rem; }
.field { margin-bottom: 1.1rem; }
label { display: block; font-size: .9rem; margin-bottom: .4rem; font-weight: 500; }
.req { color: #008F61; }
input, select, textarea { width: 100%; padding: .7rem .85rem; border: 1px solid #C5E8D9; border-radius: 8px; font-size: 1rem; font-family: inherit; background: #FFFFFF; transition: border .15s, box-shadow .15s; }
input:focus, select:focus, textarea:focus { outline: none; border-color: #00A872; background: #fff; box-shadow: 0 0 0 3px rgba(0,168,114,.15); }
textarea { min-height: 130px; resize: vertical; }
button, .btn { width: 100%; padding: .85rem; background: #00A872; color: #fff; border: none; border-radius: 8px; font-size: 1rem; font-family: inherit; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; transition: background .15s; }
button:hover, .btn:hover { background: #007854; color: #fff; }
.btn-secondary { background: #F0FFF8; color: #00A872; }
.btn-secondary:hover { background: #E0F7EE; color: #007854; }
.errors { background: #FFF0EF; border: 1px solid #FFDCDA; color: #D94848; border-radius: 8px; padding: .75rem 1rem; margin-bottom: 1rem; font-size: .875rem; }
.errors ul { list-style: none; }
.errors li + li { margin-top: .25rem; }
.hint { font-size: .8rem; color: #4F6A5E; margin-top: .25rem; }
.actions { display: flex; gap: .5rem; margin-top: 1rem; flex-wrap: wrap; }
.actions a { flex: 1; min-width: 140px; }
.track-code { display: inline-block; background: #F0FFF8; border: 2px dashed #00A872; color: #007854; padding: .75rem 1.5rem; border-radius: 10px; font-size: 1.4rem; font-weight: 700; letter-spacing: 1px; direction: ltr; margin: 1rem 0; }
.status-badge { display: inline-block; padding: .35rem .9rem; border-radius: 20px; font-size: .85rem; font-weight: 600; }
.status-submitted { background: #E0F7EE; color: #4F6A5E; }
.status-reviewing, .status-assigned, .status-processing { background: #FFFDF6; color: #AB7F0C; }
.status-resolved { background: #E9FFF7; color: #0E2A1F; }
.status-rejected { background: #FFF0EF; color: #993030; }
.info-row { display: flex; padding: .6rem 0; border-bottom: 1px solid #E0F7EE; }
.info-row:last-child { border-bottom: none; }
.info-row .k { width: 140px; color: #4F6A5E; font-size: .9rem; }
.info-row .v { flex: 1; font-weight: 500; }
</style>
