// 클라우드 타로 프론트 설정
// 배포 시 nginx에서 /api 를 백엔드로 프록시하므로 기본값은 '/api'.
// 백엔드를 직접 호출하려면 예) 'http://<백엔드주소>:8000/api' 로 변경.
window.CONFIG = {
  API_BASE: "/api",
  // 백엔드가 아직 없을 때도 화면/데모가 동작하도록 하는 목(mock) 모드.
  // 백엔드 연동이 끝나면 false 로 변경.
  USE_MOCK: true,
};
