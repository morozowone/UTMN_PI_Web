"use strict";

const gameConfig = {
  rowsCount: 21,
  colsCount: 21,
  speed: 4,
  winFoodCount: 5,
};

const configManager = {
  settings: gameConfig,

  init(userSettings) {
    Object.assign(this.settings, userSettings);
    document.getElementById("win-goal").textContent = this.settings.winFoodCount;
  },

  getRowsCount() {
    return this.settings.rowsCount;
  },

  getColsCount() {
    return this.settings.colsCount;
  },

  getSpeed() {
    return this.settings.speed;
  },

  getWinFoodCount() {
    return this.settings.winFoodCount;
  },

  validate() {
    const result = {
      isValid: true,
      errors: [],
    };

    if (this.settings.rowsCount < 10 || this.settings.rowsCount > 30) {
      result.isValid = false;
      result.errors.push("Количество строк должно быть от 10 до 30.");
    }

    if (this.settings.colsCount < 10 || this.settings.colsCount > 30) {
      result.isValid = false;
      result.errors.push("Количество столбцов должно быть от 10 до 30.");
    }

    if (this.settings.speed < 1 || this.settings.speed > 10) {
      result.isValid = false;
      result.errors.push("Скорость должна быть от 1 до 10.");
    }

    if (this.settings.winFoodCount < 5 || this.settings.winFoodCount > 50) {
      result.isValid = false;
      result.errors.push("Цель должна быть от 5 до 50 яблок.");
    }

    return result;
  },
};

const gameMap = {
  cells: null,
  occupiedCells: null,

  init(rowsCount, colsCount) {
    const gameTable = document.getElementById("game-field");
    gameTable.innerHTML = "";
    this.cells = {};
    this.occupiedCells = [];
    
    for (let row = 0; row < rowsCount; row++) {
      const tableRow = document.createElement("tr");
      tableRow.classList.add("game-row");
      gameTable.appendChild(tableRow);
      
      for (let col = 0; col < colsCount; col++) {
        const tableCell = document.createElement("td");
        tableCell.classList.add("game-cell");
        this.cells[`x${col}_y${row}`] = tableCell;
        tableRow.appendChild(tableCell);
      }
    }
  },

  render(snakePoints, foodPoint) {
    for (const cell of this.occupiedCells) {
      cell.className = "game-cell";
    }
    
    this.occupiedCells = [];
    
    snakePoints.forEach((point, index) => {
      const snakeCell = this.cells[`x${point.x}_y${point.y}`];
      snakeCell.classList.add(index === 0 ? "snake-head-part" : "snake-body-part");
      this.occupiedCells.push(snakeCell);
    });
    
    const foodCell = this.cells[`x${foodPoint.x}_y${foodPoint.y}`];
    foodCell.classList.add("apple-item");
    this.occupiedCells.push(foodCell);
    
    document.getElementById("score-display").textContent = gameSnake.bodyLength;
  },
};

const gameSnake = {
  body: null,
  direction: null,
  lastDirection: null,
  bodyLength: 0,

  init(startBody, direction) {
    this.body = startBody;
    this.direction = direction;
    this.lastDirection = direction;
    this.updateBodyLength();
  },

  getBody() {
    return this.body;
  },

  updateBodyLength() {
    this.bodyLength = this.body.length - 1;
  },

  getLastDirection() {
    return this.lastDirection;
  },

  isOnPoint(point) {
    return this.body.some(
      (snakePoint) => snakePoint.x === point.x && snakePoint.y === point.y
    );
  },

  makeStep() {
    const nextHeadPoint = this.getNextHeadPoint();
    this.body.unshift(nextHeadPoint);
    this.body.pop();
    this.lastDirection = this.direction;
  },

  grow() {
    const lastIndex = this.body.length - 1;
    const lastPoint = this.body[lastIndex];
    const lastPointClone = Object.assign({}, lastPoint);
    this.body.push(lastPointClone);
    this.updateBodyLength();
  },

  getNextHeadPoint() {
    const headPoint = this.body[0];
    
    switch (this.direction) {
      case "up":
        if (headPoint.y <= 0) {
          return { x: headPoint.x, y: configManager.getRowsCount() - 1 };
        }
        return { x: headPoint.x, y: headPoint.y - 1 };
      case "right":
        if (headPoint.x >= configManager.getColsCount() - 1) {
          return { x: 0, y: headPoint.y };
        }
        return { x: headPoint.x + 1, y: headPoint.y };
      case "down":
        if (headPoint.y >= configManager.getRowsCount() - 1) {
          return { x: headPoint.x, y: 0 };
        }
        return { x: headPoint.x, y: headPoint.y + 1 };
      case "left":
        if (headPoint.x <= 0) {
          return { x: configManager.getColsCount() - 1, y: headPoint.y };
        }
        return { x: headPoint.x - 1, y: headPoint.y };
    }
  },

  setDirection(direction) {
    this.direction = direction;
  },
};

const gameFood = {
  x: null,
  y: null,

  getCoordinates() {
    return {
      x: this.x,
      y: this.y,
    };
  },

  setCoordinates(point) {
    this.x = point.x;
    this.y = point.y;
  },

  isOnPoint(point) {
    return this.x === point.x && this.y === point.y;
  },
};

const gameStatus = {
  currentStatus: null,

  setPlaying() {
    this.currentStatus = "playing";
  },

  setStopped() {
    this.currentStatus = "stopped";
  },

  setFinished() {
    this.currentStatus = "finished";
  },

  isPlaying() {
    return this.currentStatus === "playing";
  },

  isStopped() {
    return this.currentStatus === "stopped";
  },
};

const gameEngine = {
  configManager,
  gameMap,
  gameSnake,
  gameFood,
  gameStatus,
  gameInterval: null,

  init(userSettings) {
    this.configManager.init(userSettings);
    const validation = this.configManager.validate();
    
    if (!validation.isValid) {
      validation.errors.forEach(error => console.error(error));
      return;
    }
    
    this.gameMap.init(
      this.configManager.getRowsCount(),
      this.configManager.getColsCount()
    );
    
    this.setupEventHandlers();
    this.resetGame();
  },

  resetGame() {
    this.stopGame();
    this.gameSnake.init(this.getInitialSnakeBody(), "up");
    this.gameFood.setCoordinates(this.getRandomEmptyCell());
    this.renderGame();
  },

  startGame() {
    this.gameStatus.setPlaying();
    this.gameInterval = setInterval(
      () => this.gameStep(),
      1000 / this.configManager.getSpeed()
    );
    this.updatePlayButton("Стоп");
  },

  stopGame() {
    this.gameStatus.setStopped();
    clearInterval(this.gameInterval);
    this.updatePlayButton("Старт");
  },

  finishGame() {
    this.gameStatus.setFinished();
    clearInterval(this.gameInterval);
    this.updatePlayButton("Игра завершена", true);
  },

  updatePlayButton(text, disabled = false) {
    const playButton = document.getElementById("play-toggle-btn");
    playButton.textContent = text;
    disabled
      ? playButton.classList.add("disabled-btn")
      : playButton.classList.remove("disabled-btn");
  },

  getInitialSnakeBody() {
    return [
      {
        x: Math.floor(this.configManager.getColsCount() / 2),
        y: Math.floor(this.configManager.getRowsCount() / 2),
      },
    ];
  },

  setupEventHandlers() {
    document
      .getElementById("play-toggle-btn")
      .addEventListener("click", () => this.handlePlayClick());
    
    document
      .getElementById("reset-game-btn")
      .addEventListener("click", () => this.handleNewGameClick());
    
    document.addEventListener("keydown", (event) => this.handleKeyPress(event));
  },

  renderGame() {
    this.gameMap.render(this.gameSnake.getBody(), this.gameFood.getCoordinates());
  },

  getRandomEmptyCell() {
    const freeCells = [];
    
    for (let x = 0; x < this.configManager.getColsCount(); x++) {
      for (let y = 0; y < this.configManager.getRowsCount(); y++) {
        const point = { x, y };
        if (!this.gameSnake.isOnPoint(point) && !this.gameFood.isOnPoint(point)) {
          freeCells.push(point);
        }
      }
    }
    
    const randomIndex = Math.floor(Math.random() * freeCells.length);
    return freeCells[randomIndex];
  },

  handlePlayClick() {
    if (this.gameStatus.isPlaying()) {
      this.stopGame();
    } else if (this.gameStatus.isStopped()) {
      this.startGame();
    }
  },

  handleNewGameClick() {
    this.resetGame();
  },

  handleKeyPress(event) {
    if (!this.gameStatus.isPlaying()) {
      return;
    }
    
    const direction = this.getDirectionFromKey(event.code);
    if (this.canChangeDirection(direction)) {
      this.gameSnake.setDirection(direction);
    }
  },

  getDirectionFromKey(code) {
    switch (code) {
      case "KeyW":
      case "ArrowUp":
        return "up";
      case "KeyD":
      case "ArrowRight":
        return "right";
      case "KeyS":
      case "ArrowDown":
        return "down";
      case "KeyA":
      case "ArrowLeft":
        return "left";
      default:
        return "";
    }
  },

  canChangeDirection(direction) {
    const oppositeDirections = {
      up: 'down',
      down: 'up',
      left: 'right',
      right: 'left',
    };
    
    return direction && direction !== oppositeDirections[this.gameSnake.direction];
  },

  checkWinCondition() {
    return this.gameSnake.bodyLength >= this.configManager.getWinFoodCount();
  },

  canMove() {
    const nextHeadPoint = this.gameSnake.getNextHeadPoint();
    return !this.gameSnake.isOnPoint(nextHeadPoint);
  },

  gameStep() {
    if (!this.canMove()) {
      return this.finishGame();
    }
    
    if (this.gameFood.isOnPoint(this.gameSnake.getNextHeadPoint())) {
      this.gameSnake.grow();
      this.gameFood.setCoordinates(this.getRandomEmptyCell());
      
      if (this.checkWinCondition()) {
        this.finishGame();
      }
    }
    
    this.gameSnake.makeStep();
    this.renderGame();
  },
};

window.onload = () => gameEngine.init();