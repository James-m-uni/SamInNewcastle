import * as THREE from 'three';

const container = document.getElementById('threeContainer');

const create3DEnvironment = () => {
    const renderer = new THREE.WebGLRenderer();

    const fieldOfView = 75;

    const aspect = 2;

    const near = 0.1;

    const far = 5;

    const camera = new THREE.PerspectiveCamera(fieldOfView, aspect, near, far);

    camera.position.z = 3;

    const scene = new THREE.Scene();

    const width = 1;
    const height = 1;
    const depth = 1;
    const geometry = new THREE.BoxGeometry(width, height, depth);

    const material = new THREE.MeshBasicMaterial({color: 0xc2c5cc})
    const cube = new THREE.Mesh(geometry, material);

    scene.add(cube);
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.render(scene, camera);

    container.appendChild(renderer.domElement);
};

create3DEnvironment();
