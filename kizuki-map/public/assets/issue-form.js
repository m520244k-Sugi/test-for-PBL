'use strict';
const types = {
  road: [['road_damage','道路の陥没・破損'],['sidewalk','歩道・タイル破損'],['flood','浸水・水たまり']],
  building: [['streetlight','街灯・設備故障'],['building_damage','建物・構造物破損']],
  nature: [['fallen_tree','倒木・枝の落下'],['pest','害虫・生き物']],
  other: [['other','その他']]
};
const category = document.querySelector('[name="category"]');
const issue = document.querySelector('[name="issue_type"]');
const selected = issue.dataset.selected;
function updateIssues() {
  const previous = issue.value || selected;
  issue.replaceChildren();
  for (const [value, title] of types[category.value] || types.other) {
    const opt = new Option(title, value);issue.add(opt);
  }
  if ([...issue.options].some(o=>o.value===previous)) issue.value=previous;
}
category.addEventListener('change',updateIssues);
updateIssues();
