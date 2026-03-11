<div class="tabs-box mb-4">
  <div class="tabs-grid">

    <!-- Censo -->
    <div class="tab-item">
      <a class="tab-link" href="#">
        <i class="fas fa-file-signature"></i>
        <span>Censo</span>
        <i class="fas fa-caret-down"></i>
      </a>
      <div class="sub-menu">
        <a href="/cardiovascular/nuevo">
          <i class="fas fa-plus"></i> Agregar
        </a>
        <a href="/cardiovascular">
          <i class="fas fa-list"></i> Lista
        </a>

        <a href="/cardiovascular/reportes">
          <i class="fas fa-file"></i> Reportes
        </a>
     
      </div>
    </div>

    

    <!-- Otras Complicaciones -->
    <div class="tab-item">
      <a class="tab-link" href="#">
        <i class="fas fa-heartbeat"></i>
        <span>Otras Complicaciones</span>
        <i class="fas fa-caret-down"></i>
      </a>
      <div class="sub-menu">
        <a href="/complicaciones/nuevo">
          <i class="fas fa-plus"></i> Agregar
        </a>
        <a href="/complicaciones">
          <i class="fas fa-list"></i> Lista
        </a>
      </div>
    </div>

    

    <!-- Complicaciones Crónicas -->
    <div class="tab-item">
      <a class="tab-link" href="#">
        <i class="fas fa-syringe"></i>
        <span>Complicaciones Crónicas</span>
        <i class="fas fa-caret-down"></i>

      </a>
      <div class="sub-menu">
        <a href="/cronicas/nuevo">
          <i class="fas fa-plus"></i> Agregar
        </a>
        <a href="/cronicas">
          <i class="fas fa-list"></i> Lista
        </a>
      </div>
    </div>

    <!-- Alto Riesgo HTA -->
    <div class="tab-item">
      <a class="tab-link" href="#">
        <i class="fas fa-heart-broken"></i>
        <span>Alto Riesgo HTA</span>
                <i class="fas fa-caret-down"></i>

      </a>
      <div class="sub-menu">
        <a href="/riesgo/nuevo">
          <i class="fas fa-plus"></i> Agregar
        </a>
        <a href="/riesgo">
          <i class="fas fa-list"></i> Lista
        </a>
      </div>
    </div>

    
    <div class="tab-item">
      <a class="tab-link" href="#">
        <i class="fas fa-chart-bar"></i>
        <span>Otros Total Cardio</span>
        <i class="fas fa-caret-down"></i>
      </a>
      <div class="sub-menu">
        <a href="/total/nuevo">
          <i class="fas fa-plus"></i> Agregar
        </a>
        <a href="/total">
          <i class="fas fa-list"></i> Lista
        </a>
      </div>
    </div>

     <div class="tab-item">
  <a class="tab-link" href="/cardiovascular/consolidado" >
    <i class="fas fa-file-excel"></i>
    <span>Reporte General Consolidado Cardiovascular</span>
  </a>
</div>



    


  </div>
</div>

<style>
  .tabs-box {
    background: linear-gradient(135deg, #ede7f6, #ffffff);
    border: 2px solid #d8dbdd;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 4px 10px rgba(123, 61, 240, 0.08);
  }

  .tabs-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
  }

  .tab-item {
    position: relative;
  }

  .tab-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 10px 14px;
    font-weight: 600;
    color: #1474c2;
    background-color: #f6f3ff;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.25s ease-in-out;
    border: 1px solid transparent;
    min-width: 210px;
  }

  .tab-link i {
    font-size: 1.1rem;
  }

  .tab-link span {
    flex-grow: 1;
    text-align: center;
  }

  .tab-link:hover {
    background-color: #66abda;
    transform: translateY(-3px);
    border-color: #0c4b9e;
    color: white;
  }

  .sub-menu {
    display: none;
    position: absolute;
    top: 42px;
    left: 0;
    background: white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    border-radius: 8px;
    flex-direction: column;
    min-width: 180px;
    z-index: 100;
  }

  .sub-menu a {
    padding: 8px 14px;
    color: #333;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background 0.3s;
  }

  .sub-menu a:hover {
    background: #f0f0f0;
  }

  .tab-item:hover .sub-menu {
    display: flex;
  }
</style>
